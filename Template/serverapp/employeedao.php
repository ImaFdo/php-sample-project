<?php
require_once('commondao.php');
require_once('genderdao.php');
require_once('employee.php');
require_once('gender.php');


class EmployeeDao
{
    private static function setData($row)
    {
        $employee = new Employee();
        $employee->setId($row['id']);
        $employee->setName($row['name']);
        $employee->setNic($row['nic']);
        // $employee->setGender($row['gender_id']);
        $employee->setGender(GenderDao::getById($row['gender_id']));

        return $employee;
    }
    public static function getAll()
    {

        $sql = "SELECT * FROM employee";
        $result = CommonDao::get($sql);

        $employees = array();

        while ($row = mysqli_fetch_assoc($result)) {

            array_push($employees, self::setData($row));
        }
        return $employees;
    }

    public static function getAllByName($name)
    {

        $sql = "SELECT * FROM employee WHERE name LIKE '%" . $name . "%'  ";
        // $sql = "SELECT * FROM employee WHERE name = '" . $name . "' ";

        $result = CommonDao::get($sql);

        $employees = array();

        while ($row = mysqli_fetch_assoc($result)) {

            array_push($employees, self::setData($row));
        }
        return $employees;
    }

    public static function getAllByGender($gender)
    {

        $sql = "SELECT * FROM employee WHERE gender_id =" . $gender->id;

        $result = CommonDao::get($sql);

        $employees = array();

        while ($row = mysqli_fetch_assoc($result)) {

            array_push($employees, self::setData($row));
        }
        return $employees;
    }

    public static function getByNameAndGender($name, $gender)
    {

        $sql = "SELECT * FROM employee WHERE gender_id =" . $gender->getId() . " AND name LIKE '%" . $name . "%'  ";

        $result = CommonDao::get($sql);

        $employees = array();

        while ($row = mysqli_fetch_assoc($result)) {

            array_push($employees, self::setData($row));
        }
        return $employees;
    }

       public static function add($employee){
$name = $employee->getname();
$nic = $employee->getNic();
$gender_id = $employee->getGender()->getid();
        
$sql= "INSERT INTO employee (name,nic,gender_id) VALUES ('$name', '$nic',$gender_id)";

$result = CommonDao::get($sql);
return $result;
    //    echo($sql);
    }

    public static function update($employee) {
    $id = $employee->getId(); // assuming the employee has an ID to identify the record
    $name = $employee->getName();
    $nic = $employee->getNic();
    $gender_id = $employee->getGender()->getId();

    $sql = "UPDATE employee SET name = '$name', nic = '$nic', gender_id = $gender_id WHERE id = $id";

    //echo($sql); 
 $result = CommonDao::get($sql);
return $result;
}

 public static function delete($employee) {
    $id = $employee->getId(); 
    $name = $employee->getName();
    $nic = $employee->getNic();
    $gender_id = $employee->getGender()->getId();

    $sql = "DELETE FROM employee WHERE id = $id";

    //echo($sql); 
 $result = CommonDao::get($sql);
return $result;
}

}
