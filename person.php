
<?php

class Person {
    private $name;
    private $age;

 function __construct($name, $age = null) {
    $this->name = $name;
    $this->age = $age;
  }
  function get_name() {
    return $this->name;
  }

  function get_age() {
    return $this->age;
  }
}

class Teacher extends Person{

    function showPresentation() {
        return "Presentation in process";
    }
}
class Student extends Person{

     function doExam() {
        return "Doing exam";
    }
}

$teacher = new Teacher("Anna", 30);
$student1 = new Student("Toms", 15);
$student2 = new Student("Laura", 16);


echo $teacher->get_name() . ": " . $teacher->showPresentation();
echo PHP_EOL;

echo $student1->get_name() . ": " . $student1->doExam();
echo PHP_EOL;

echo $student2->get_name() . ": " . $student2->doExam();
?>

