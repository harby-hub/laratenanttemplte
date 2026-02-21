<?php

namespace App\Roles\Resources;

class Collection extends \Illuminate\Http\Resources\Json\ResourceCollection {
    public $collects = Resource::class;
}
