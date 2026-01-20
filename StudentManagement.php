<?php

// 3.Create a mini Student Management System using OOP concepts:

// Classes Required:

// Person (Abstract Class)
// Properties: name, email, phone
// Abstract method: getRole()
// Student (extends Person)
// Additional Properties: studentId, course, semester, marks[]
// Methods: addMarks(), calculateGPA(), getRole()
// Teacher (extends Person)
// Additional Properties: teacherId, department, subjects[]
// Methods: addSubject(), getRole()
// Features to Implement:

// Add new students
// Add new teachers
// Display all students in a table
// Display all teachers in a table
// Calculate and display student GPA

abstract class Person {
    protected $name;
    protected $email;
    protected $phone;

    public function __construct($name, $email, $phone) {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
    }

    abstract public function getRole();
}

class Student extends Person {
    private $studentId;
    private $course;
    private $semester;
    private $marks = [];

    public function __construct($name, $email, $phone, $studentId, $course, $semester) {
        parent::__construct($name, $email, $phone);
        $this->studentId = $studentId;
        $this->course = $course;
        $this->semester = $semester;
    }

    public function addMarks($marks) {
        $this->marks = array_merge($this->marks, $marks);
    }

    public function calculateGPA() {
        if (count($this->marks) === 0) {
            return 0;
        }
        $total = array_sum($this->marks);
        return $total / count($this->marks);
    }

    public function getRole() {
        return "Student";
    }

    public function getDetails() {
        return [
            'Name' => $this->name,
            'Email' => $this->email,
            'Phone' => $this->phone,
            'Student ID' => $this->studentId,
            'Course' => $this->course,
            'Semester' => $this->semester,
            'GPA' => $this->calculateGPA()
        ];
    }
}

class Teacher extends Person {
    private $teacherId;
    private $department;
    private $subjects = [];

    public function __construct($name, $email, $phone, $teacherId, $department) {
        parent::__construct($name, $email, $phone);
        $this->teacherId = $teacherId;
        $this->department = $department;
    }

    public function addSubject($subject) {
        $this->subjects[] = $subject;
    }

    public function getRole() {
        return "Teacher";
    }

    public function getDetails() {
        return [
            'Name' => $this->name,
            'Email' => $this->email,
            'Phone' => $this->phone,
            'Teacher ID' => $this->teacherId,
            'Department' => $this->department,
            'Subjects' => implode(", ", $this->subjects)
        ];
    }
}

// Example usage
$student1 = new Student("Alice", "alice@example.com", "1234567890", "S001", "Computer Science", 2); 
$student1->addMarks([85, 90, 78]);
$student2 = new Student("Bob", "bob@example.com", "0987654321", "S002", "Mathematics", 1); 
$student2->addMarks([88, 92, 80]);
$teacher1 = new Teacher("Dr. Smith", "smith@example.com", "5555555555", "T001", "Computer Science");    
$teacher1->addSubject("Data Structures");
$teacher1->addSubject("Algorithms");
$teacher2 = new Teacher("Prof. Johnson", "johnson@example.com", "4444444444", "T002", "Mathematics");
$teacher2->addSubject("Calculus");
$teacher2->addSubject("Linear Algebra");
$students = [$student1, $student2];
$teachers = [$teacher1, $teacher2];
// Display Students
echo "<h2>Students</h2>";  
echo "<table border='1'>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Student ID</th>
            <th>Course</th>
            <th>Semester</th>
            <th>GPA</th>
        </tr>";
foreach ($students as $student) {
    $details = $student->getDetails();
    echo "<tr>
            <td>{$details['Name']}</td>
            <td>{$details['Email']}</td>
            <td>{$details['Phone']}</td>
            <td>{$details['Student ID']}</td>
            <td>{$details['Course']}</td>
            <td>{$details['Semester']}</td>
            <td>" . number_format($details['GPA'], 2) . "</td>
          </tr>";
}
echo "</table>";

// Display Teachers
echo "<h2>Teachers</h2>";
echo "<table border='1'>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Teacher ID</th>
            <th>Department</th>
            <th>Subjects</th>
        </tr>";
foreach ($teachers as $teacher) {
    $details = $teacher->getDetails();
    echo "<tr>
            <td>{$details['Name']}</td>
            <td>{$details['Email']}</td>
            <td>{$details['Phone']}</td>
            <td>{$details['Teacher ID']}</td>
            <td>{$details['Department']}</td>
            <td>{$details['Subjects']}</td>
          </tr>";
}
echo "</table>";
?>
