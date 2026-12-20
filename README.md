# Brain Games

[![Actions Status](https://github.com/temuryqudrat/php-project-45/actions/workflows/hexlet-check.yml/badge.svg)](https://github.com/temuryqudrat/php-project-45/actions)

Brain Games — мой первый учебный проект на Хекслете. В нём пять консольных игр на PHP. Чтобы выиграть, нужно ответить правильно три раза подряд. Если ошибиться, игра покажет правильный ответ и закончится.

## Требования

- PHP CLI 8.0 или новее
- Composer 2
- GNU Make для команд `make`
- Для линтера — расширения PHP SimpleXML, Tokenizer и XMLWriter

## Установка и запуск

Выполни команды в корне проекта:

```sh
make install
make brain-games
```

Игры можно запустить командой из таблицы или напрямую из `bin`, например `./bin/brain-even`.

| Игра | Запуск | Демонстрация |
| --- | --- | --- |
| Чётное ли число? | `make brain-even` | [Победа и ошибка](docs/brain-even.cast) |
| Калькулятор | `make brain-calc` | [Победа и ошибка](docs/brain-calc.cast) |
| НОД | `make brain-gcd` | [Победа и ошибка](docs/brain-gcd.cast) |
| Арифметическая прогрессия | `make brain-progression` | [Победа и ошибка](docs/brain-progression.cast) |
| Простое ли число? | `make brain-prime` | [Победа и ошибка](docs/brain-prime.cast) |

[Пример приветствия](docs/brain-games.cast). Чтобы посмотреть запись игры, запусти, например, `asciinema play docs/brain-even.cast`.

## Проверка

```sh
make validate
make lint
```
