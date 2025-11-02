<?php

namespace App;  


class Developer extends Worker
{

    use HasRest;

    public string $some;

    public function work()
    {
        print_r("I'm coding");
    }

}