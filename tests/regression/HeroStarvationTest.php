<?php

// As in GetResearchingCacheTest, exercise the real query builders without a
// production database or mysqli connection. Run with warnings as exceptions.
if (function_exists('mysqli_query')) {
    passthru(escapeshellarg(PHP_BINARY) . ' -d disable_functions=mysqli_query ' . escapeshellarg(__FILE__), $status);
    exit($status);
}

if (!function_exists('mysqli_query')) {
    function mysqli_query($connection, $query)
    {
        if (preg_match('/\bSET\s+WHERE\b|\bWHERE\s+heroid\s*=\s*$/i', $query)) {
            throw new RuntimeException('Invalid SQL: ' . $query);
        }
        $GLOBALS['queries'][] = preg_replace('/\s+/', ' ', trim($query));
        return true;
    }
}

define('TB_PREFIX', 'test_');
require_once __DIR__ . '/../../src/Utils/Math.php';
require_once __DIR__ . '/../../GameEngine/Database/DatabaseHeroQueries.php';
require_once __DIR__ . '/../../GameEngine/Database/DatabaseTroopQueries.php';
require_once __DIR__ . '/../../GameEngine/Database/DatabaseMovementQueries.php';
require_once __DIR__ . '/../../GameEngine/Automation/AutomationStarvation.php';

error_reporting(E_ALL);
set_error_handler(static function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

final class HeroStarvationDatabase
{
    use DatabaseHeroQueries;
    use DatabaseTroopQueries;
    use DatabaseMovementQueries;

    public $dblink;
    public $heroRows = [];
    public $cropCredits = [];
    public $updatedVillages = [];
    public $owner = 7;
    private static $heroCache = [], $heroFieldCache = [], $heroVillageCache = [];
    private static $unitsCache = [], $reinforcementsCache = [], $villageReinforcementsCache = [], $villageFromReinforcementsCache = [], $oasisArrayReinforcementsCache = [], $oasisReinforcementsCache = [];
    private static $prisonersCache = [], $marketMovementCache = [];

    public function escape_input(...$args) { return $args; }
    public function escape($value) { return $value; }
    private static function returnCachedContent(&$cache, $key) { return $cache[$key] ?? null; }
    public function mysqli_fetch_all($result) { return $this->heroRows; }
    public function getUserField($uid, $field, $mode) { return 1; }
    public function getVillageField($vref, $field) { return $this->owner; }
    public function modifyResource($vref, $wood, $clay, $iron, $crop, $mode) { $this->cropCredits[] = $crop; }
    public function setVillageField($vref, $fields, $values) { $this->updatedVillages[] = $vref; }
    public function seedStaleHeroCache() { self::$heroCache['700'] = [['heroid' => 999, 'unit' => 1, 'level' => 0]]; }
}

final class HeroStarvationHarness
{
    use AutomationStarvation;

    public function run($type, $troops, $deficit = 5, $owner = 7, $subtype = 0, $vref = 42)
    {
        $this->starvationKillTroops(['owner' => $owner, 'wref' => $vref], $troops, $type, $subtype, $deficit, 20, 1000);
    }
}

function requireCondition($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message . "\nQueries: " . implode("\n", $GLOBALS['queries']));
    }
}

function hasQuery($needle)
{
    foreach ($GLOBALS['queries'] as $query) {
        if (str_contains($query, $needle)) return true;
    }
    return false;
}

function resetFixture($rows = [])
{
    $GLOBALS['queries'] = [];
    $GLOBALS['database'] = new HeroStarvationDatabase();
    $GLOBALS['database']->heroRows = $rows;
    // A stale living cache must never cause the wrong hero row to be updated.
    $GLOBALS['database']->seedStaleHeroCache();
}

$GLOBALS['h1_full'] = [['crop' => 6]];
$GLOBALS['u1'] = ['crop' => 2];
$GLOBALS['u2'] = ['crop' => 3];
$hero = [['heroid' => 123, 'unit' => 1, 'level' => 0]];
$test = new HeroStarvationHarness();

// A ghost in a starving village never kills an unrelated hero, never credits
// hero crop, clears the exact village's marker and reaches village bookkeeping.
resetFixture();
$test->run(2, ['hero' => 1]);
requireCondition(hasQuery('dead=0 AND uid=7'), 'Must query the current living hero, bypassing the stale cache');
requireCondition(!hasQuery('UPDATE `test_hero`'), 'Ghost must not update a hero row');
requireCondition(hasQuery('hero = GREATEST(hero - 1, 0) WHERE vref = 42'), 'Ghost marker was not removed');
requireCondition($database->cropCredits === [0], 'Ghost must not credit crop');
requireCondition($database->updatedVillages === [42], 'Starvation bookkeeping was skipped');

// A real hero as the only troop previously caused an empty SET clause even
// though the hero UPDATE succeeded. Both rows must be updated in this case.
resetFixture($hero);
$test->run(2, ['hero' => 1]);
requireCondition(hasQuery('UPDATE `test_hero` SET dead = 1, health = 0 WHERE heroid = 123'), 'Hero death was not recorded');
requireCondition(hasQuery('hero = GREATEST(hero - 1, 0) WHERE vref = 42'), 'Living hero marker was not removed');
requireCondition($database->cropCredits === [11], 'Living hero crop accounting changed');

// Multi-type casualties plus a hero: one unit update must include all keys.
resetFixture($hero);
$test->run(2, ['u1' => 1, 'u2' => 1, 'hero' => 1], 8);
requireCondition(hasQuery('u1 = GREATEST(u1 - 1, 0)') && hasQuery('hero = GREATEST(hero - 1, 0)'), 'Ordinary casualty and hero were not both removed');
requireCondition(hasQuery('u2 = GREATEST(u2 - 1, 0)'), 'Second unit type was lost');

// A hero is not killed while ordinary troops remain.
resetFixture($hero);
$test->run(2, ['u1' => 3, 'hero' => 1], 1);
requireCondition(hasQuery('u1 = GREATEST(u1 - 1, 0)'), 'Ordinary unit starvation changed');
requireCondition(!hasQuery('test_hero') && !hasQuery('hero = GREATEST'), 'Hero was killed with surviving units');

// Stale flags must be cleaned from each type of troop group, not the owner's
// other villages. Empty reinforcements/prisoners are deleted, traps released,
// and a completely starved marching group is marked processed as before.
foreach ([0, 1, 3] as $type) {
    resetFixture();
    $group = ['id' => 91, 'from' => 41, 'to' => 42, 'wref' => 42, 'moveid' => 92, 'hero' => 1, 't11' => 1];
    $test->run($type, $group);
    $expected = [0 => "DELETE from test_enforcement where id = '91'", 1 => 'DELETE FROM test_prisoners WHERE id IN(91)', 3 => 'UPDATE test_movement set proc = 1 where moveid IN(92)'];
    requireCondition(hasQuery($expected[$type]), "Did not remove ghost from troop group $type");
    requireCondition(!hasQuery('UPDATE `test_hero`'), "Ghost in group $type changed a hero row");
    requireCondition($database->cropCredits === [0], "Ghost in group $type credited crop");
    if ($type === 1) requireCondition(hasQuery('u99o = GREATEST(u99o - 1, 0)'), 'Occupied trap was not released');

    resetFixture($hero);
    $test->run($type, $group);
    requireCondition(hasQuery($expected[$type]), "Did not remove the living hero from troop group $type");
    requireCondition(hasQuery('UPDATE `test_hero` SET dead = 1, health = 0 WHERE heroid = 123'), "Hero death in group $type was not recorded");
    requireCondition($database->cropCredits === [11], "Living hero crop accounting changed in group $type");
}

// A bad owner must never use getHero(0), which means SELECT all hero rows.
resetFixture($hero);
$test->run(2, ['hero' => 1], 5, 0);
requireCondition(!hasQuery('test_hero') && hasQuery('hero = GREATEST(hero - 1, 0)'), 'Missing owner caused a global hero lookup');

// No empty SQL can reach the driver even if another caller supplies no units
// or a missing/invalid hero ID. A normal numeric-string ID stays supported.
resetFixture();
foreach ([null, '', 0, '0', -1, 'invalid', '1 OR 1=1'] as $badId) {
    requireCondition($database->modifyHero('dead', 1, $badId) === false, 'Invalid hero ID was accepted');
}
requireCondition($database->modifyUnit(42, [], [], []) === true, 'Empty unit list was not a no-op');
requireCondition($GLOBALS['queries'] === [], 'Invalid/empty update queried the driver');
requireCondition($database->modifyHero('dead', 1, '123') && hasQuery('WHERE heroid = 123'), 'Valid numeric-string ID was rejected');

// The shared prisoner-discard cleanup stays restricted to the hero owner.
resetFixture();
requireCondition($database->KillMyHero(0) === false && $GLOBALS['queries'] === [], 'Missing owner caused broad cleanup');
$database->KillMyHero(7);
requireCondition(hasQuery('where uid = 7 AND dead = 0'), 'Owner-scoped hero death missing');
requireCondition(hasQuery('SET u.hero = 0 WHERE v.owner = 7'), 'Owner village marker cleanup missing');
requireCondition(hasQuery('SET e.hero = 0 WHERE v.owner = 7'), 'Owner reinforcement cleanup missing');

// Subsequent villages in the same tick can still receive starvation updates.
resetFixture();
$test->run(2, ['hero' => 1], 5, 7, 0, 42);
$test->run(2, ['u1' => 3], 1, 7, 0, 43);
requireCondition($database->updatedVillages === [42, 43], 'A ghost prevented a following village from being processed');

fwrite(STDOUT, "Hero starvation regression tests passed.\n");
