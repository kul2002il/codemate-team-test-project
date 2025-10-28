# Выполненное тестовое задание от CodeMate Team

## Установка и запуск в Dev окружении

```bash
# Имя пути к текущей директории не должно содержать русских символов и пробелов.
git clone git@github.com:kul2002il/codemate-team-test-project.git .

composer install
cp .env.dev .env

./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate

# Запуск автотестов
./vendor/bin/sail test
```
