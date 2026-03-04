<?php

require_once 'Student.php';
require_once 'Database.php';

class Enrollment {
    private int     $enrollmentId;
    private Student $student;
    private string  $courseName;
    private string  $enrollmentDate;
    private PDO     $pdo;

    public function __construct(
        Student $student,
        string  $courseName     = '',
        string  $enrollmentDate = '',
        int     $enrollmentId   = 0
    ) {
        $this->student        = $student;
        $this->courseName     = $courseName;
        $this->enrollmentDate = $enrollmentDate;
        $this->enrollmentId   = $enrollmentId;
        $this->pdo            = Database::getInstance()->getConnection();
    }

    public function getEnrollmentId():   int     { return $this->enrollmentId;   }
    public function getStudent():        Student { return $this->student;        }
    public function getCourseName():     string  { return $this->courseName;     }
    public function getEnrollmentDate(): string  { return $this->enrollmentDate; }

    public function setCourseName(string $v):     void { $this->courseName     = $v; }
    public function setEnrollmentDate(string $v): void { $this->enrollmentDate = $v; }

    public function create(): bool {
        try {
            $this->pdo->beginTransaction();

            $stmtStudent = $this->pdo->prepare("
                INSERT INTO student (FirstName, LastName, Email)
                VALUES (:fn, :ln, :em)
            ");
            $stmtStudent->execute([
                ':fn' => $this->student->getFirstName(),
                ':ln' => $this->student->getLastName(),
                ':em' => $this->student->getEmail(),
            ]);
            $sid = (int) $this->pdo->lastInsertId();
            $this->student->setStudentId($sid);

            $stmtEnroll = $this->pdo->prepare("
                INSERT INTO enrollment (StudentId, CourseName, EnrollmentDate)
                VALUES (:sid, :co, :dt)
            ");
            $stmtEnroll->execute([
                ':sid' => $sid,
                ':co'  => $this->courseName,
                ':dt'  => $this->enrollmentDate,
            ]);
            $this->enrollmentId = (int) $this->pdo->lastInsertId();

            $this->pdo->commit();
            return true;
        } catch (PDOException $ex) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public static function readAll(): array {
        $pdo  = Database::getInstance()->getConnection();
        $stmt = $pdo->query("
            SELECT
                s.StudentId,
                s.FirstName,
                s.LastName,
                s.Email,
                e.EnrollmentId,
                e.CourseName,
                e.EnrollmentDate
            FROM   student s
            INNER JOIN enrollment e ON s.StudentId = e.StudentId
            ORDER  BY s.StudentId DESC
        ");
        return $stmt->fetchAll();
    }

    public static function readOne(int $studentId): ?array {
        $pdo  = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("
            SELECT
                s.StudentId,
                s.FirstName,
                s.LastName,
                s.Email,
                e.EnrollmentId,
                e.CourseName,
                e.EnrollmentDate
            FROM   student s
            INNER JOIN enrollment e ON s.StudentId = e.StudentId
            WHERE  s.StudentId = :sid
        ");
        $stmt->execute([':sid' => $studentId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function update(): bool {
        try {
            $this->pdo->beginTransaction();

            $stmtStudent = $this->pdo->prepare("
                UPDATE student
                SET    FirstName = :fn,
                       LastName  = :ln,
                       Email     = :em
                WHERE  StudentId = :sid
            ");
            $stmtStudent->execute([
                ':fn'  => $this->student->getFirstName(),
                ':ln'  => $this->student->getLastName(),
                ':em'  => $this->student->getEmail(),
                ':sid' => $this->student->getStudentId(),
            ]);

            $stmtEnroll = $this->pdo->prepare("
                UPDATE enrollment
                SET    CourseName     = :co,
                       EnrollmentDate = :dt
                WHERE  StudentId = :sid
            ");
            $stmtEnroll->execute([
                ':co'  => $this->courseName,
                ':dt'  => $this->enrollmentDate,
                ':sid' => $this->student->getStudentId(),
            ]);

            $this->pdo->commit();
            return true;
        } catch (PDOException $ex) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public static function delete(int $studentId): bool {
        try {
            $pdo  = Database::getInstance()->getConnection();
            $stmt = $pdo->prepare("DELETE FROM student WHERE StudentId = :sid");
            return $stmt->execute([':sid' => $studentId]);
        } catch (PDOException $ex) {
            return false;
        }
    }
}
?>