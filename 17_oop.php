<?php


class User
{
    //properties are attributes that belong to the class
    public $name;
    public $email;
    public $password;

    //A consturctor is a method that runs when an object is created
    public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    //metod is a function that belongs to the class
    function set_name($name)
    {
        $this->name = $name;
    }

    function get_name()
    {
        return $this->name;
    }
}

//Instatiate a user object
$user1 = new User('Brad', 'FV9mG@example.com', 'password');
$user2 = new User('Jim', 'jim@jim', 'xsxqx');

// echo $user1->email;
// echo $user2->name;

//Inheritance
class Employee extends User
{
    public $role;
    public function __construct($name, $email, $password, $role)
    {
        parent::__construct($name, $email, $password);
        $this->role = $role;
    }

    public function get_role()
    {
        return $this->role;
    }
}

$employee1= new Employee('Brad', 'FV9mG@example.com', 'password', 'Developer');
echo $employee1->get_role();