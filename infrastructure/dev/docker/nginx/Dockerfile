FROM nginx:1.15
MAINTAINER Dmytro Stelmakh <dmitry.stelmakh@wbstraining.de>

RUN usermod -u 1000 www-data

ADD nginx.conf /etc/nginx/nginx.conf
ADD server.conf /etc/nginx/conf.d/

EXPOSE 80
EXPOSE 443