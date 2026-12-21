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

Запись [приветствия](https://asciinema.org/a/XNHUeeVynBNwNaZA) показывает запуск `make brain-games`.

| Игра | Запуск | Запись |
| --- | --- | --- |
| Чётное ли число? | `make brain-even` | [Смотреть](https://asciinema.org/a/aVRV25bXDsJH8mVE) |
| Калькулятор | `make brain-calc` | [Смотреть](https://asciinema.org/a/F0LzvhLbgxTJ5dNd) |
| НОД | `make brain-gcd` | [Смотреть](https://asciinema.org/a/FbdlzCDj8Q19LUgq) |
| Арифметическая прогрессия | `make brain-progression` | [Смотреть](https://asciinema.org/a/nOTCeBH8g6B3mBs7) |
| Простое ли число? | `make brain-prime` | [Смотреть](https://asciinema.org/a/So4CYeM0mcpA2IFC) |

## Проверка

```sh
make validate
make lint
```
