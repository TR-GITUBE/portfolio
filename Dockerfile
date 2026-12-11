# =====================================================================
# Dockerfile de l'application portfolio (ECF4)
# Construit une image contenant PHP 8 + Apache pour servir l'application.
# Commande de construction : docker build -t portfolio .
# =====================================================================

# ---- Image de base --------------------------------------------------
# On part d'une image officielle : PHP 8.2 avec le serveur web Apache
# déjà configuré. Fixer une version précise garantit des builds
# reproductibles (pas de surprise si l'image "latest" change).
FROM php:8.2-apache

# ---- Extension MySQL ------------------------------------------------
# L'application se connecte à MySQL via PDO (voir Core/DbConnect.php).
# L'extension pdo_mysql n'est pas activée par défaut dans l'image PHP :
# "docker-php-ext-install" est l'outil fourni par les images PHP officielles
# pour compiler et activer une extension.
RUN docker-php-ext-install pdo_mysql

# ---- Copie de l'application -----------------------------------------
# On copie le code source de l'application dans le dossier servi par Apache
# (/var/www/html). ATTENTION : le nom du dossier contient des espaces et des
# parenthèses ; la forme "COPY source dest" découpe les arguments sur les
# espaces et échouerait. On utilise donc la forme JSON (crochets + virgules),
# la seule qui gère correctement les chemins avec espaces.
COPY ["MVC_blog(autreMethode)-ssForm - githubECF4", "/var/www/html/"]

# ---- Racine du site --------------------------------------------------
# Le point d'entrée de l'application est public/index.php : on indique
# donc à Apache de servir uniquement le dossier public/.
# Sécurité : les contrôleurs, modèles et l'autoloader restent ainsi
# INACCESSIBLES depuis le web (seul public/ est exposé).
# La variable APACHE_DOCUMENT_ROOT est prise en charge par l'image officielle
# php:apache ; la ligne sed remplace le DocumentRoot par défaut.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

# ---- Port exposé ------------------------------------------------------
# 80 = port d'écoute d'Apache dans le conteneur.
# Il sera mappé vers un port de la machine hôte (ex. 8080:80)
# par docker-compose.yml ou par l'option -p de "docker run".
EXPOSE 80
