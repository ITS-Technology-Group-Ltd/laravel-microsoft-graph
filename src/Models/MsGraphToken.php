<?php

namespace Dcblogdev\MsGraph\Models;

use Illuminate\Database\Eloquent\Model;

class MsGraphToken extends Model
{
    protected $guarded = [];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->setConnection(config('msgraph.dbConnection'));
    }
}
