FROM php:8.2-apache

# Install mysqli
RUN docker-php-ext-install mysqli

# Enable SSL
RUN a2enmod ssl

# Copy SSL cert
COPY ssl/cert.pem /etc/apache2/ssl/cert.pem
COPY ssl/key.pem /etc/apache2/ssl/key.pem

# Copy SSL config
COPY http.conf /etc/apache2/sites-available/000-default.conf
COPY ssl.conf /etc/apache2/sites-available/default-ssl.conf

# Enable HTTP redirect and SSL site
RUN a2ensite 000-default
RUN a2ensite default-ssl

EXPOSE 80
EXPOSE 443
