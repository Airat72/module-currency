Модуль "Курсы валют" для 1С-Битрикс
Описание

Модуль добавляет новую сущность — курсы валют — с возможностью фильтрации и вывода в виде списка.

Структура модуля:

C:\OSPanel\home\bitrix\local
├── components
│ └── miel
│ ├── currency.filter
│ │ ├── .description.php
│ │ ├── class.php
│ │ └── templates
│ │ └── .default
│ │ └── template.php
│ └── currency.list
│ ├── .description.php
│ ├── class.php
│ └── templates
│ └── .default
│ └── template.php
├── lib
│ └── CurrencyTable.php
└── modules
└── miel
├── include.php
└── install
├── index.php
└── components

Для тестировнаия приложен файл currency_test.php
