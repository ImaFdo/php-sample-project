<?php

require_once('genderdao.php');
require_once('employeedao.php');
require_once('gender.php');
require_once('employeecontroller.php');
require_once('gendercontroller.php');


//echo(json_encode(GenderDao::getById(2)));
// echo(json_encode(EmployeeDao::getAll()));
//echo(json_encode(EmployeeDao::getAllByName('imasha')));
//echo(json_encode(EmployeeDao::getAllByGender(GenderDao::getById(2))));

// echo(json_encode(EmployeeDao::getByNameAndGender('imasha',GenderDao::getById(2))));

$emp = new Employee();

$emp ->setName("cat");
$emp ->setNic("12345554880");
$emp ->setGender(GenderController::getById(1));

EmployeeController::post($emp);

// $emp = new Employee();

// $emp->setId(7); 
// $emp->setName("kasun");
// $emp->setNic("99999999922");
// $emp->setGender(GenderDao::getById(1)); 

// EmployeeController::put($emp);

// $emp = new Employee();

// $emp->setId(6); 
// $emp->setName("Nimal");
// $emp->setNic("12345554433");
// $emp->setGender(GenderDao::getById(1)); 

// EmployeeDao::delete($emp);

// echo(GenderController::getAll());

?>  