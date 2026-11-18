FROM nginx:stable-alpine

COPY docker/default.conf /etc/nginx/conf.d/default.conf
COPY css/ /usr/share/nginx/html/frontend/css/
COPY js/ /usr/share/nginx/html/frontend/js/
COPY assets/ /usr/share/nginx/html/frontend/assets/
COPY vendor/ /usr/share/nginx/html/frontend/vendor/
