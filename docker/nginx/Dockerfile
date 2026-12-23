FROM nginx:stable-alpine3.24
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY public /var/www/html/public
RUN mkdir -p /var/www/html/storage/app/public /var/www/html/public/build \
    && ln -s /var/www/html/storage/app/public /var/www/html/public/storage
