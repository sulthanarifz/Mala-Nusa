<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class AccountWidget extends Widget
{
    protected string $view = 'filament.widgets.account-widget';

    protected int | string | array $columnSpan = 2;

    protected static ?int $sort = 1;
}
