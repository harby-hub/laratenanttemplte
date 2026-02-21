<?php

namespace App\Core\Resources\AgentToken;

class Collection extends \App\Core\Resources\Collection {
    public $collects = Resource::class;
    public $Repository = \App\Core\Repositories\Token::class ;
}
