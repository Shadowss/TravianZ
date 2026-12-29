#!/bin/sh
# Prepares the shared state folder and starts one role of the image:
#   web   Apache (default)
#   cron  the game automation, in a loop
set -eu

state=/state
for folder in GameEngine/Notes GameEngine/Prevention GameEngine/Admin/Mods Templates var/log sessions; do
	mkdir -p "$state/$folder"
done

# config.php finds languages and graphic packs relative to its own folder,
# and lives in the state folder.
ln -sfn /var/www/html/GameEngine/Lang "$state/GameEngine/Lang"
ln -sfn /var/www/html/gpack "$state/gpack"

# The system message starts as the repository has it.
[ -e "$state/Templates/text.tpl" ] ||
	install -o www-data -g www-data -m 644 /usr/local/share/travianz-text.tpl "$state/Templates/text.tpl"

find "$state" -type d -exec chown www-data:www-data {} +
chmod 700 "$state/sessions"

case "${1:-web}" in
	web)
		exec apache2-foreground
		;;
	cron)
		cd /var/www/html
		echo "cron: waiting for the installation"
		trap 'exit 0' TERM INT
		while true; do
			if [ -f var/installed ]; then
				setpriv --reuid=www-data --regid=www-data --clear-groups php cron.php || true
			fi
			sleep 5 &
			wait $!
		done
		;;
	*)
		exec "$@"
		;;
esac
