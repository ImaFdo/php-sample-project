<?php

require_once('genderdao.php');
require_once('employeedao.php');
require_once('gender.php');

//echo(json_encode(GenderDao::getById(2)));
// echo(json_encode(EmployeeDao::getAll()));
//echo(json_encode(EmployeeDao::getAllByName('imasha')));
//echo(json_encode(EmployeeDao::getAllByGender(GenderDao::getById(2))));

echo(json_encode(EmployeeDao::getByNameAndGender('imasha',GenderDao::getById(2))));

$emp = new Employee();

$emp ->setName("Nimal");
$emp ->setNic("12345554433");
$emp ->setGender(GenderDao::getById(1));

EmployeeDao:: add($emp);
?>  