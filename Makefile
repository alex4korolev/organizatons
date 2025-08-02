up:
	./vendor/bin/sail up -d
	
down:
	./vendor/bin/sail down

install:
	composer install
	
migrate:
	./vendor/bin/sail artisan migrate

seed:
	docker exec -it organizations-laravel.test-1 bash -c 'php artisan db:seed'
	

