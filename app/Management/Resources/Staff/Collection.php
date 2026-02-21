<?php

namespace App\Management\Resources\Staff;

class Collection extends \App\Core\Resources\Collection {
    public $collects = Resource::class;

    public $Repository = \App\Management\Repositories\Staff::class;
}
