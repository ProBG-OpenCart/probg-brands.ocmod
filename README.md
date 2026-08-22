# ProBG Brands за OpenCart 3

Самостоятелен модул за OpenCart 3, който показва предлаганите марки/производители като лога с директни връзки към стандартните страници на производителите.

Модулът е предназначен основно за началната страница, но може да бъде поставен във всеки OpenCart layout чрез стандартната система **Design → Layouts**.

## Версия

Текуща разработвана версия: **0.1.0**

## Инсталационен пакет

Готовият пакет за директна инсталация през **Extensions → Installer** е:

`probg-brands.ocmod.zip`

Архивът съдържа директория `upload/` в root и се генерира автоматично от файловете на текущата версия.

## Основни възможности

- използва стандартните OpenCart manufacturers и не дублира данните за марките;
- показва логото на производителя с линк към `product/manufacturer/info`;
- режим **Избрани марки** с autocomplete търсене;
- ако няма избрани марки, автоматично показва всички производители;
- ръчно подреждане на избраните марки;
- режим **Всички марки**;
- сортиране на всички марки по `sort_order` или по име;
- опция за показване само на марки с активни продукти в текущия store;
- опция за скриване на производители без зададено лого;
- опция за показване на името под логото;
- многоезично заглавие и описание на блока;
- показване/скриване на заглавието;
- описанието се показва само когато е попълнено за текущия език;
- настройка на ширина и височина на логата;
- ограничение на броя показвани марки;
- отделен брой колони за desktop, tablet и mobile;
- два frontend режима: **Grid** и **Carousel**;
- autoplay, interval и loop настройки за carousel;
- lazy loading и `decoding="async"` за изображенията;
- responsive frontend без зависимост от Bootstrap JavaScript;
- поддръжка на `prefers-reduced-motion`;
- няма допълнителни таблици в базата данни — настройките се пазят чрез стандартния OpenCart module storage.

## Структура

```text
upload/
├── admin/
│   ├── controller/extension/module/probg_brands.php
│   ├── language/bg-bg/extension/module/probg_brands.php
│   ├── language/en-gb/extension/module/probg_brands.php
│   └── view/template/extension/module/probg_brands.twig
└── catalog/
    ├── controller/extension/module/probg_brands.php
    ├── language/bg-bg/extension/module/probg_brands.php
    ├── language/en-gb/extension/module/probg_brands.php
    ├── model/extension/module/probg_brands.php
    ├── view/javascript/probg_brands/
    │   ├── probg_brands.css
    │   └── probg_brands.js
    └── view/theme/default/template/extension/module/probg_brands.twig
```

## Инсталация

1. Изтеглете `probg-brands.ocmod.zip` от репото.
2. В OpenCart отворете **Extensions → Installer** и качете пакета.
3. Отворете **Extensions → Extensions → Modules**.
4. Инсталирайте **ProBG Brands**.
5. Създайте нова инстанция на модула и запазете настройките.
6. От **Design → Layouts → Home** добавете модула в желаната позиция, например `Content Top` или `Content Bottom`.

## Настройки

### Заглавие и описание

За всеки активен език могат да се зададат отделни **Заглавие** и **Описание**. Заглавието може да бъде скрито чрез настройката **Покажи заглавието**. Описанието се визуализира под заглавието само ако има въведен текст за текущия език.

Описанието е обикновено текстово поле и се извежда безопасно от Twig без HTML интерпретация.

### Източник на марки

**Избрани марки** — администраторът избира конкретни производители с autocomplete. Редът в списъка е редът на визуализация.

Ако режимът е **Избрани марки**, но списъкът е празен, модулът автоматично преминава към всички производители, достъпни за текущия store. Така празният избор не води до празен блок на витрината.

**Всички марки** — модулът автоматично взема всички производители, достъпни за текущия store. Може да ги сортира по OpenCart `sort_order` или по име.

### Само марки с активни продукти

Когато настройката е включена, се показват само производители, които имат поне един продукт със:

- `status = 1`;
- `date_available <= NOW()`;
- връзка към текущия `store_id`.

### Лога

Логото се взема директно от стандартното поле `manufacturer.image`. Ако **Скрий марки без лого** е изключено, се използва стандартното `no_image.png` изображение.

### Grid

Grid режимът използва CSS Grid и отделни настройки за броя колони на desktop, tablet и mobile.

### Carousel

Carousel режимът е реализиран с чист JavaScript и поддържа:

- Previous / Next controls;
- autoplay;
- configurable interval;
- loop;
- автоматично преизчисляване при resize;
- пауза при hover/focus;
- изключване на автоматичните анимации при `prefers-reduced-motion`.

## Данни и база

Модулът не създава собствени таблици. Инстанциите и настройките се пазят чрез стандартния `setting/module` механизъм на OpenCart.

## Съвместимост

Извършена е code-level проверка спрямо официалния код на **OpenCart 3.0.3.7** и **OpenCart 3.0.3.9**.

Потвърдени са използваните интерфейси за:

- `setting/module` — създаване, редакция и изтриване на module instances;
- `catalog/manufacturer` в администрацията и catalog частта;
- `user/user_group::addPermission()`;
- `Document::addStyle()` и `Document::addScript()`;
- Twig 2.x шаблони и стандартния OpenCart autocomplete;
- Extension Installer директориите, използвани от пакета.

Модулът не използва API или структура, които са налични само в OpenCart 3.0.3.9, затова текущият код е съвместим на архитектурно ниво с **3.0.3.7**.

Преди stable release остава реален install/frontend тест върху чиста инсталация на всяка официално поддържана версия.

## Подкрепа

Ако модулът ви е полезен и искате да подкрепите разработката:

[![Buy me a coffee](https://img.shields.io/badge/Buy%20me%20a%20coffee-Revolut-0075EB?style=for-the-badge&logo=revolut&logoColor=white)](https://revolut.me/vtotev)

## Лиценз

Copyright © ProBG.
