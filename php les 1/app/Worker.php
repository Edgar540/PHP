<?php

   /* fix value */
    //str
    //int/float
    //bool
    //null

    //array

        
    /* dynamic value */
    //function

namespace App;

abstract class Worker implements WorkerInterface
{

    

    private string $name;
    private int $age;
    private array $hours;
    private string $role;
    private string $roleInFuture;

    public function __construct($name, $age, $hours)
    {
        $this->name = $name;
        $this->age = $age;
        $this->hours = $hours;
    } 

    public function setHours($hours)
    {
        $this->hours = $hours;
    }

    public function getHours(): array
    {
        return $this->hours;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }




    public function setRole($role)
    {
        $this->role = $role;
    }

    public function getRole(): string{
        return $this->role;
    }


}