<?php
require_once "include/db.php";
session_start();

try {
    $conn->beginTransaction();

    // Insert main resume info
    $stmt = $conn->prepare("INSERT INTO resumes (full_name, title, email, phone, location, linkedin, portfolio, summary)
                            VALUES (:full_name, :title, :email, :phone, :location, :linkedin, :portfolio, :summary)");
    $stmt->execute([
        ':full_name' => $_POST['full_name'] ?? '',
        ':title' => $_POST['title'] ?? '',
        ':email' => $_POST['email'] ?? '',
        ':phone' => $_POST['phone'] ?? '',
        ':location' => $_POST['location'] ?? '',
        ':linkedin' => $_POST['linkedin'] ?? '',
        ':portfolio' => $_POST['portfolio'] ?? '',
        ':summary' => $_POST['summary'] ?? ''
    ]);

    $resume_id = $conn->lastInsertId();

    // Process comma-separated skills
    if (!empty($_POST['skills'])) {
        $skills = explode(',', $_POST['skills']);
        $skillStmt = $conn->prepare("INSERT INTO skills (resume_id, skill_name) VALUES (:resume_id, :skill_name)");
        foreach ($skills as $skill) {
            $skill = trim($skill);
            if ($skill !== '') {
                $skillStmt->execute([
                    ':resume_id' => $resume_id,
                    ':skill_name' => $skill
                ]);
            }
        }
    }

    // Process education (as JSON string array)
    if (!empty($_POST['education'])) {
        $educationArray = json_decode($_POST['education'], true);
        if (is_array($educationArray)) {
            $eduStmt = $conn->prepare("INSERT INTO education (resume_id, degree, institution, year, gpa_awards)
                                       VALUES (:resume_id, :degree, :institution, :year, :gpa_awards)");
            foreach ($educationArray as $edu) {
                $eduStmt->execute([
                    ':resume_id' => $resume_id,
                    ':degree' => $edu['degree'] ?? '',
                    ':institution' => $edu['institution'] ?? '',
                    ':year' => $edu['year'] ?? '',
                    ':gpa_awards' => $edu['gpa_awards'] ?? ''
                ]);
            }
        }
    }

    // Process experience
    if (!empty($_POST['experience'])) {
        $experienceArray = json_decode($_POST['experience'], true);
        if (is_array($experienceArray)) {
            $expStmt = $conn->prepare("INSERT INTO experience (resume_id, job_title, company_name, duration, responsibilities)
                                       VALUES (:resume_id, :job_title, :company_name, :duration, :responsibilities)");
            foreach ($experienceArray as $exp) {
                $expStmt->execute([
                    ':resume_id' => $resume_id,
                    ':job_title' => $exp['job_title'] ?? '',
                    ':company_name' => $exp['company_name'] ?? '',
                    ':duration' => $exp['duration'] ?? '',
                    ':responsibilities' => $exp['responsibilities'] ?? ''
                ]);
            }
        }
    }

    // Process certifications
    if (!empty($_POST['certificates'])) {
        $certs = json_decode($_POST['certificates'], true);
        if (is_array($certs)) {
            $certStmt = $conn->prepare("INSERT INTO certifications (resume_id, title, issuer, year)
                                        VALUES (:resume_id, :title, :issuer, :year)");
            foreach ($certs as $cert) {
                $certStmt->execute([
                    ':resume_id' => $resume_id,
                    ':title' => $cert['title'] ?? '',
                    ':issuer' => $cert['issuer'] ?? '',
                    ':year' => $cert['year'] ?? ''
                ]);
            }
        }
    }

    // Process projects
    if (!empty($_POST['projects'])) {
        $projects = json_decode($_POST['projects'], true);
        if (is_array($projects)) {
            $projStmt = $conn->prepare("INSERT INTO projects (resume_id, title, description, link)
                                        VALUES (:resume_id, :title, :description, :link)");
            foreach ($projects as $proj) {
                $projStmt->execute([
                    ':resume_id' => $resume_id,
                    ':title' => $proj['title'] ?? '',
                    ':description' => $proj['description'] ?? '',
                    ':link' => $proj['link'] ?? ''
                ]);
            }
        }
    }

    // Languages (comma separated string)
    if (!empty($_POST['languages'])) {
        $langs = explode(',', $_POST['languages']);
        $langStmt = $conn->prepare("INSERT INTO languages (resume_id, language) VALUES (:resume_id, :language)");
        foreach ($langs as $lang) {
            $lang = trim($lang);
            if ($lang !== '') {
                $langStmt->execute([
                    ':resume_id' => $resume_id,
                    ':language' => $lang
                ]);
            }
        }
    }

    // Interests (comma separated string)
    if (!empty($_POST['interests'])) {
        $interests = explode(',', $_POST['interests']);
        $intStmt = $conn->prepare("INSERT INTO interests (resume_id, interest) VALUES (:resume_id, :interest)");
        foreach ($interests as $interest) {
            $interest = trim($interest);
            if ($interest !== '') {
                $intStmt->execute([
                    ':resume_id' => $resume_id,
                    ':interest' => $interest
                ]);
            }
        }
    }

    $conn->commit();

    // Redirect after saving
    header("Location: create_resume.php?success=1");
    exit();

} catch (PDOException $e) {
    $conn->rollBack();
    echo "Error saving resume: " . $e->getMessage();
}