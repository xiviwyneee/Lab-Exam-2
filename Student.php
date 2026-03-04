<?php

class Student {
    private int    $studentId;
    private string $firstName;
    private string $lastName;
    private string $email;

    public function __construct(
        string $firstName = '',
        string $lastName  = '',
        string $email     = '',
        int    $studentId = 0
    ) {
        $this->studentId = $studentId;
        $this->firstName = $firstName;
        $this->lastName  = $lastName;
        $this->email     = $email;
    }

    
    public function getStudentId(): int    { return $this->studentId; }
    public function getFirstName(): string { return $this->firstName; }
    public function getLastName():  string { return $this->lastName;  }
    public function getEmail():     string { return $this->email;     }

 
    public function setStudentId(int $v):    void { $this->studentId = $v; }
    public function setFirstName(string $v): void { $this->firstName = $v; }
    public function setLastName(string $v):  void { $this->lastName  = $v; }
    public function setEmail(string $v):     void { $this->email     = $v; }
}
?>