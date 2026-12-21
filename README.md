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

| Игра | Запуск |
| --- | --- |
| Чётное ли число? | `make brain-even` |
| Калькулятор | `make brain-calc` |
| НОД | `make brain-gcd` |
| Арифметическая прогрессия | `make brain-progression` |
| Простое ли число? | `make brain-prime` |

## Проверка

```sh
make validate
make lint
```
