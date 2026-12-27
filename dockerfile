



# Image de base : PHP version 8.3 avec le serveur web Apache
# FROM permet de choisir l'image qui servira de base à notre conteneur
FROM php:8.3-apache

# Installation des extensions PHP nécessaires pour communiquer avec MySQL
# PDO permet à PHP de se connecter à une base de données
# pdo_mysql permet à PDO de communiquer avec MySQL
RUN docker-php-ext-install pdo pdo_mysql

