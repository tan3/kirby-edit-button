# Edit Button for Kirby

![Plugin Preview](src/assets/kirby-edit-button.png)

Adds an Edit Button to the Frontend to quickly edit the current page in the panel. Only shown if user is logged in.

Works with caching enabled, because the auth check is done with javascript.

## Requirements

This plugin requires Kirby 4.x and newer. 

## Installation

### [Kirby CLI](https://github.com/getkirby/cli)

    kirby plugin:install tan3/kirby-edit-button

### Git submodule

    git submodule add https://github.com/tan3/kirby-edit-button.git site/plugins/edit-button

### Composer

    composer require tan3/kirby-edit-button

### Copy and Paste

1. [Download](https://github.com/tan3/kirby-edit-button/archive/master.zip) the contents of this repository as Zip file.
2. Rename the extracted folder to `edit-button` and copy it into the `site/plugins/` directory in your project.


## Quickstart

Include the snippet in your `footer.php` or `layout.php`

```php

<?php snippet('edit-button') ?>

```

## License

[MIT](https://opensource.org/licenses/MIT)
