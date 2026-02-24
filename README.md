# order-office
----------------------

Symfony 6.3
1.   build docker containers in project folder :
         
         $  docker-compose build

2.   run docker containers in project folder :
         
         $  docker-compose up --d

3.   log into docker container with command :
         
         $  docker-compose exec fpm sh
         
4.   install project dependencies with [composer](https://getcomposer.org/) and [Yarn](https://yarnpkg.com/) :
         
         $  composer install
         $  yarn install
         $  yarn encore dev