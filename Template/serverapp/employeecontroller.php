<?php

class EmployeeController
{
    public static function getAll()
    {
$employees = EmployeeDao::getAll();
echo json_encode($employees);
    }

    public static function getAllByName($name)
    {
$employees = EmployeeDao::getAllByName($name);
echo json_encode($employees);
    }
        public static function getAllByGender($gender)
    {
        $employees = EmployeeDao::getAllByGender($gender);
echo json_encode($employees);
    }

        public static function getByNameAndGender($name, $gender)
    {
 $employees = EmployeeDao::getByNameAndGender($name, $gender);
echo json_encode($employees);
    }
public static function post($employee)
    {
        $response = EmployeeDao::add($employee);
        return $response;
    }

    public static function put($employee)
    {
        $response = EmployeeDao::update($employee);
        return $response;
    }

    public static function delete($employee)
    {
         $response = EmployeeDao::delete($employee);
        return $response;
    }

}
