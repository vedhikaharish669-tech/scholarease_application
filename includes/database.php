
<?php
/**
 * ScholarEase database connection and application storage.
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/**
 * Connect to the existing ScholarEase MySQL database.
 */
function get_database_connection(): mysqli
{
    $host = '127.0.0.1';
    $username = 'scholarease_user';
    $password = 'ScholarEase_Test_2026!';
    $database = 'scholarease_db';
    $port = 3306;

    $conn = new mysqli(
        $host,
        $username,
        $password,
        $database,
        $port
    );

    $conn->set_charset('utf8mb4');

    return $conn;
}

/**
 * Save a validated application using a prepared statement.
 */
function save_application(array $result): void
{
    $data = $result['data'];

    $status = !empty($result['eligible'])
        ? 'Eligible'
        : 'Not Eligible';

    $conn = get_database_connection();

    try {
        $stmt = $conn->prepare(
            "INSERT INTO students (
                full_name,
                email,
                phone,
                date_of_birth,
                gender,
                course,
                institution,
                annual_income,
                academic_percentage,
                scholarship_category,
                application_status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $fullName = $data['full_name'];
        $email = $data['email'];
        $phone = $data['mobile'];
        $dob = $data['dob'];
        $gender = $data['gender'];
        $course = $data['course'];
        $institution = $data['institution'];
        $income = (float) $data['income'];
        $marks = (float) $data['marks'];
        $category = $data['category'];

        $stmt->bind_param(
            'sssssssddss',
            $fullName,
            $email,
            $phone,
            $dob,
            $gender,
            $course,
            $institution,
            $income,
            $marks,
            $category,
            $status
        );

        $stmt->execute();

        $stmt->close();

    } finally {
        $conn->close();
    }
}
