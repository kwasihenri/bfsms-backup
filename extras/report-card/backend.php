<?php
include_once("verifyRoleRedirect.php");
// Inputs
$uid = $_SESSION["uid"] ?? null;
$schoolId = $_SESSION["school_id"] ?? null;
$studentId = isset($_GET['sid']) ? $_GET['sid'] : (isset($_POST['sid']) ? $_POST['sid'] : '');
$mode = isset($_GET['mode']) ? $_GET['mode'] : (isset($_POST['mode']) ? $_POST['mode'] : 'semi');
$term = isset($_GET['term']) ? $_GET['term'] : (isset($_POST['term']) ? $_POST['term'] : '');
$year = isset($_GET['year']) ? intval($_GET['year']) : (isset($_POST['year']) ? intval($_POST['year']) : intval(date('Y')));

header('Content-Type: application/json');

if(!$schoolId){ echo json_encode(["success"=>false, "message"=>"not authenticated"]); exit; }
if(!$studentId){ echo json_encode(["success"=>false, "message"=>"student id (sid) is required"]); exit; }

$studentIdEsc = mysqli_real_escape_string($conn, $studentId);
$termEsc = mysqli_real_escape_string($conn, $term);

// Load school & student
$schoolSql = "SELECT * FROM schools WHERE id='".$schoolId."'";
$studentSql = "SELECT * FROM students WHERE id='".$studentIdEsc."' AND school_id='".$schoolId."'";
$schRes = mysqli_query($conn, $schoolSql);
$stdRes = mysqli_query($conn, $studentSql);
if(!$schRes){ echo json_encode(["success"=>false, "message"=>"could not fetch school info"]); exit; }
if(!$stdRes || mysqli_num_rows($stdRes)===0){ echo json_encode(["success"=>false, "message"=>"student not found in this school"]); exit; }
$school = mysqli_fetch_array($schRes);
$student = mysqli_fetch_array($stdRes);
$class = $student["class"];
$classSection = $student["section"];

// Class totals & teacher
$totalInClassRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students WHERE school_id='".$schoolId."' AND class='".$class."'");
$totalInClass = ($totalInClassRes? (int)mysqli_fetch_array($totalInClassRes)["total"] : 0);
$teacher = null;
$teacherQ = mysqli_query($conn, "SELECT * FROM teachers WHERE school_id='".$schoolId."' AND class='".$class."' AND section='".$classSection."' LIMIT 1");
if($teacherQ && mysqli_num_rows($teacherQ)>0){ $teacher = mysqli_fetch_array($teacherQ); }

// Attendance (by year; refine with term dates later if needed)
$totalAttendance = 0; $attendance = 0;
$taQ = mysqli_query($conn, "SELECT COUNT(*) AS total FROM attendence WHERE school_id='".$schoolId."' AND student_id='".$studentIdEsc."' AND YEAR(date)='".$year."'");
if ($taQ) { $totalAttendance = (int)mysqli_fetch_array($taQ)["total"]; }
$aQ = mysqli_query($conn, "SELECT COUNT(*) AS total FROM attendence WHERE school_id='".$schoolId."' AND student_id='".$studentIdEsc."' AND attendence='1' AND YEAR(date)='".$year."'");
if ($aQ) { $attendance = (int)mysqli_fetch_array($aQ)["total"]; }

// Subjects for the class
$subjects = [];
$subRes = mysqli_query($conn, "SELECT subject_name FROM subjects WHERE school_id='".$schoolId."' AND class='".$class."'");
if ($subRes) { while($row = mysqli_fetch_assoc($subRes)) { $subjects[] = $row['subject_name']; } }

// Aggregate marks by assessment_type into 50/50 buckets
$subjectsData = [];
foreach ($subjects as $subj) {
    $subjEsc = mysqli_real_escape_string($conn, $subj);
    $whereTermYear = '';
    if ($term !== '') { $whereTermYear .= " AND e.term='".$termEsc."'"; }
    if ($year) { $whereTermYear .= " AND e.year='".$year."'"; }

    $cwEarn = 0; $cwTotal = 0; $exEarn = 0; $exTotal = 0;
    // classwork
    $cwQ = mysqli_query($conn, "SELECT e.total_marks, m.marks FROM exams e INNER JOIN marks m ON e.exam_id=m.exam_id AND e.school_id=m.school_id WHERE e.school_id='".$schoolId."' AND e.class='".$class."' AND e.section='".$classSection."' AND e.subject='".$subjEsc."' AND e.assessment_type='classwork'".$whereTermYear." AND m.student_id='".$studentIdEsc."'");
    if ($cwQ) { while($r = mysqli_fetch_assoc($cwQ)) { $cwEarn += floatval($r['marks']); $cwTotal += floatval($r['total_marks']); } }
    // exam
    $exQ = mysqli_query($conn, "SELECT e.total_marks, m.marks FROM exams e INNER JOIN marks m ON e.exam_id=m.exam_id AND e.school_id=m.school_id WHERE e.school_id='".$schoolId."' AND e.class='".$class."' AND e.section='".$classSection."' AND e.subject='".$subjEsc."' AND e.assessment_type='exam'".$whereTermYear." AND m.student_id='".$studentIdEsc."'");
    if ($exQ) { while($r = mysqli_fetch_assoc($exQ)) { $exEarn += floatval($r['marks']); $exTotal += floatval($r['total_marks']); } }

    $cw50 = ($cwTotal > 0) ? round(($cwEarn / $cwTotal) * 50) : 0;
    $ex50 = ($exTotal > 0) ? round(($exEarn / $exTotal) * 50) : 0;
    $total100 = $cw50 + $ex50;

    $grade = '';
    if ($total100 >= 91) $grade = 'A+';
    else if ($total100 >= 81) $grade = 'A';
    else if ($total100 >= 71) $grade = 'B+';
    else if ($total100 >= 61) $grade = 'B';
    else if ($total100 >= 51) $grade = 'C';
    else if ($total100 >= 41) $grade = 'D';
    else $grade = 'F';

    // compute class ranking for this subject within class+section
    $positionStr = "-";
    $rankQuery = "SELECT m.student_id,
        SUM(CASE WHEN e.assessment_type='classwork' THEN m.marks ELSE 0 END) AS cw_marks,
        SUM(CASE WHEN e.assessment_type='classwork' THEN e.total_marks ELSE 0 END) AS cw_total,
        SUM(CASE WHEN e.assessment_type='exam' THEN m.marks ELSE 0 END) AS ex_marks,
        SUM(CASE WHEN e.assessment_type='exam' THEN e.total_marks ELSE 0 END) AS ex_total
      FROM exams e
      INNER JOIN marks m ON e.exam_id=m.exam_id AND e.school_id=m.school_id
      WHERE e.school_id='".$schoolId."' AND e.class='".$class."' AND e.section='".$classSection."' AND e.subject='".$subjEsc."'".$whereTermYear.
      " GROUP BY m.student_id";
    $rankRes = mysqli_query($conn, $rankQuery);
    // Fallbacks if no rows (older data may not have term/year; some classes may not use sections)
    if (!$rankRes || mysqli_num_rows($rankRes) === 0) {
        // retry without term/year
        $rankQueryNoTerm = "SELECT m.student_id,
            SUM(CASE WHEN e.assessment_type='classwork' THEN m.marks ELSE 0 END) AS cw_marks,
            SUM(CASE WHEN e.assessment_type='classwork' THEN e.total_marks ELSE 0 END) AS cw_total,
            SUM(CASE WHEN e.assessment_type='exam' THEN m.marks ELSE 0 END) AS ex_marks,
            SUM(CASE WHEN e.assessment_type='exam' THEN e.total_marks ELSE 0 END) AS ex_total
          FROM exams e
          INNER JOIN marks m ON e.exam_id=m.exam_id AND e.school_id=m.school_id
          WHERE e.school_id='".$schoolId."' AND e.class='".$class."' AND e.section='".$classSection."' AND e.subject='".$subjEsc."'
          GROUP BY m.student_id";
        $rankRes = mysqli_query($conn, $rankQueryNoTerm);
        if (!$rankRes || mysqli_num_rows($rankRes) === 0) {
            // retry without section filter
            $rankQueryNoSection = "SELECT m.student_id,
                SUM(CASE WHEN e.assessment_type='classwork' THEN m.marks ELSE 0 END) AS cw_marks,
                SUM(CASE WHEN e.assessment_type='classwork' THEN e.total_marks ELSE 0 END) AS cw_total,
                SUM(CASE WHEN e.assessment_type='exam' THEN m.marks ELSE 0 END) AS ex_marks,
                SUM(CASE WHEN e.assessment_type='exam' THEN e.total_marks ELSE 0 END) AS ex_total
              FROM exams e
              INNER JOIN marks m ON e.exam_id=m.exam_id AND e.school_id=m.school_id
              WHERE e.school_id='".$schoolId."' AND e.class='".$class."' AND e.subject='".$subjEsc."'".
              ($whereTermYear!=='' ? $whereTermYear : '').
              " GROUP BY m.student_id";
            $rankRes = mysqli_query($conn, $rankQueryNoSection);
            if (!$rankRes || mysqli_num_rows($rankRes) === 0) {
                // final fallback: without term/year and without section
                $rankQueryBoth = "SELECT m.student_id,
                    SUM(CASE WHEN e.assessment_type='classwork' THEN m.marks ELSE 0 END) AS cw_marks,
                    SUM(CASE WHEN e.assessment_type='classwork' THEN e.total_marks ELSE 0 END) AS cw_total,
                    SUM(CASE WHEN e.assessment_type='exam' THEN m.marks ELSE 0 END) AS ex_marks,
                    SUM(CASE WHEN e.assessment_type='exam' THEN e.total_marks ELSE 0 END) AS ex_total
                  FROM exams e
                  INNER JOIN marks m ON e.exam_id=m.exam_id AND e.school_id=m.school_id
                  WHERE e.school_id='".$schoolId."' AND e.class='".$class."' AND e.subject='".$subjEsc."'
                  GROUP BY m.student_id";
                $rankRes = mysqli_query($conn, $rankQueryBoth);
            }
        }
    }

    if ($rankRes && mysqli_num_rows($rankRes) > 0) {
        $rankings = [];
        while($rr = mysqli_fetch_assoc($rankRes)){
            $cw_m = floatval($rr['cw_marks']); $cw_t = floatval($rr['cw_total']);
            $ex_m = floatval($rr['ex_marks']); $ex_t = floatval($rr['ex_total']);
            $cw50r = ($cw_t>0)? ($cw_m/$cw_t)*50 : 0;
            $ex50r = ($ex_t>0)? ($ex_m/$ex_t)*50 : 0;
            $totr = round($cw50r + $ex50r);
            $rankings[] = [ 'sid'=>$rr['student_id'], 'total'=>$totr ];
        }
        usort($rankings, function($a,$b){ return $b['total'] <=> $a['total']; });
        $pos = 1;
        foreach($rankings as $rk){
            if($rk['sid'] === $studentId){
                // ordinal suffix
                $suffix = 'th';
                if(!in_array(($pos%100), [11,12,13])){
                    $last = $pos % 10;
                    if($last==1) $suffix='st'; else if($last==2) $suffix='nd'; else if($last==3) $suffix='rd';
                }
                $positionStr = $pos.$suffix;
                break;
            }
            $pos++;
        }
    }

    $subjectsData[] = [
        "subject" => $subj,
        "classwork" => $cw50,
        "exam" => $ex50,
        "total" => $total100,
        "grade" => $grade,
        "position" => $positionStr
    ];
}

if (count($subjectsData) === 0) {
    $subjectsData = [["subject" => "-", "classwork" => 0, "exam" => 0, "total" => 0, "grade" => "", "position" => "-"]];
}

$overallScore = 0; $overallOut = count($subjectsData) * 100;
foreach ($subjectsData as $s) { $overallScore += (int)$s['total']; }

// Compute overall class position across subjects (same fallbacks)
$overallPositionStr = "-";
$overallRankBase = "FROM exams e
  INNER JOIN marks m ON e.exam_id=m.exam_id AND e.school_id=m.school_id
  WHERE e.school_id='".$schoolId."' AND e.class='".$class."' AND e.section='".$classSection."'";
$overallRankSelect = "SELECT m.student_id,
  SUM(CASE WHEN e.assessment_type='classwork' THEN m.marks ELSE 0 END) AS cw_marks,
  SUM(CASE WHEN e.assessment_type='classwork' THEN e.total_marks ELSE 0 END) AS cw_total,
  SUM(CASE WHEN e.assessment_type='exam' THEN m.marks ELSE 0 END) AS ex_marks,
  SUM(CASE WHEN e.assessment_type='exam' THEN e.total_marks ELSE 0 END) AS ex_total ";

$overallQ1 = $overallRankSelect." ".$overallRankBase.( $term!=='' ? " AND e.term='".$termEsc."'" : '' ).( $year? " AND e.year='".$year."'" : '' )." GROUP BY m.student_id";
$ovRes = mysqli_query($conn, $overallQ1);
if (!$ovRes || mysqli_num_rows($ovRes)===0){
    // no term/year
    $overallQ2 = $overallRankSelect." ".$overallRankBase." GROUP BY m.student_id";
    $ovRes = mysqli_query($conn, $overallQ2);
    if (!$ovRes || mysqli_num_rows($ovRes)===0){
        // drop section with term/year
        $overallRankBaseNoSec = str_replace(" AND e.section='".$classSection."'", '', $overallRankBase);
        $overallQ3 = $overallRankSelect." ".$overallRankBaseNoSec.( $term!=='' ? " AND e.term='".$termEsc."'" : '' ).( $year? " AND e.year='".$year."'" : '' )." GROUP BY m.student_id";
        $ovRes = mysqli_query($conn, $overallQ3);
        if (!$ovRes || mysqli_num_rows($ovRes)===0){
            // drop both
            $overallQ4 = $overallRankSelect." ".$overallRankBaseNoSec." GROUP BY m.student_id";
            $ovRes = mysqli_query($conn, $overallQ4);
        }
    }
}
if ($ovRes && mysqli_num_rows($ovRes)>0){
    $ovRanks = [];
    while($rr = mysqli_fetch_assoc($ovRes)){
        $cw_m = floatval($rr['cw_marks']); $cw_t = floatval($rr['cw_total']);
        $ex_m = floatval($rr['ex_marks']); $ex_t = floatval($rr['ex_total']);
        $cw50r = ($cw_t>0)? ($cw_m/$cw_t)*50 : 0;
        $ex50r = ($ex_t>0)? ($ex_m/$ex_t)*50 : 0;
        $totr = round($cw50r + $ex50r);
        $ovRanks[] = ['sid'=>$rr['student_id'], 'total'=>$totr];
    }
    usort($ovRanks, function($a,$b){ return $b['total'] <=> $a['total']; });
    $pos = 1;
    foreach($ovRanks as $rk){
        if($rk['sid'] === $studentId){
            $suffix = 'th';
            if(!in_array(($pos%100), [11,12,13])){
                $last = $pos % 10;
                if($last==1) $suffix='st'; else if($last==2) $suffix='nd'; else if($last==3) $suffix='rd';
            }
            $overallPositionStr = $pos.$suffix;
            break;
        }
        $pos++;
    }
}

// Apply overrides if any
$overrideData = null;
$ovQ = mysqli_query($conn, "SELECT data FROM report_overrides WHERE school_id='".$schoolId."' AND student_id='".$studentIdEsc."' AND (
    (".($term!==''? "term='".$termEsc."'" : "term IS NULL").") AND year='".$year."') LIMIT 1");
if($ovQ && mysqli_num_rows($ovQ)>0){
    $row = mysqli_fetch_assoc($ovQ);
    $decoded = json_decode($row['data'], true);
    if(is_array($decoded)){
        $overrideData = $decoded;
    }
}

if($overrideData && isset($overrideData['subjects']) && is_array($overrideData['subjects'])){
    $subjectsData = $overrideData['subjects'];
    // Recalculate totals based on overrides
    $overallScore = 0; $overallOut = count($subjectsData) * 100;
    foreach ($subjectsData as $s) { $overallScore += (int)($s['total'] ?? 0); }
}
$someInterests = [
    "Enjoys reading and creative writing",
    "Shows interest in English language and comprehension",
    "Demonstrates enthusiasm for mathematics and problem-solving",
    "Enjoys visual arts and creative expression",
    "Participates actively in physical education and sports",
    "Shows interest in music, rhythm, and dance",
    "Enjoys hands-on activities and craftwork",
    "Displays curiosity in science and experimentation",
    "Takes interest in technology and digital learning tools",
    "Shows enthusiasm for group activities and teamwork",
    "Interested in storytelling and public speaking",
    "Enjoys exploring nature and environmental studies",
    "Demonstrates creativity in design and innovation",
    "Interested in puzzles, logic games, and critical thinking",
    "Shows passion for cultural activities and traditions"
];

$someRemarks = [
    "Actively participates in class activities.",
    "Maintains excellent attendance.",
    "Demonstrates respectful and responsible behavior.",
    "Consistently punctual and reliable.",
    "Exhibits a calm and respectful demeanor.",
    "Completes assigned tasks with diligence.",
    "Looking forward to even greater effort next term.",
    "Well done - continue the good work.",
    "Performance meets expectations.",
    "Consistently good performance.",
    "Demonstrates excellent performance.",
    "You have great potential - aim high.",
    "Keep striving for excellence.",
    "Well done - your efforts are appreciated.",
    "Exceptional work - keep it going!",
    "Outstanding performance!",
    "Truly excellent work!",
    "Continues to impress with outstanding efforts.",
    "Consistently produces quality work - keep it up.",
    "Excellent progress - maintain this momentum.",
    "Keep up the commendable work."
];

$studentData = [
    "school" => $school["name"] ?? "School Name",
    // schools table may not have logo in schema; keep blank if not available
    "logo" => isset($school["logo"]) ? $school["logo"] : "",
    "student" => [
        "name" => trim(($student["fname"] ?? "")." ".($student["lname"] ?? "")),
        "class" => $student["class"] ?? "",
        "roll" => $student["id"] ?? "",
        "photo" => isset($student["image"]) ? ($student["image"] ?: "") : "",
        "teacher" => ($teacher && isset($teacher["fname"])) ? ($teacher["fname"]." ".($teacher["lname"] ?? "")) : "---",
        "term" => $term !== '' ? $term : "",
        "year" => $year,
        "position" => $overallPositionStr,
        "num_students" => $totalInClass,
        "date" => date("j M Y"),
        "next_term" => date("j M Y")
    ],
    "subjects" => $subjectsData,
    "totals" => ["score" => $overallScore, "out_of" => $overallOut],
    "attendance" => ["present" => $attendance, "total" => $totalAttendance],
    "remarks" => ($overrideData && isset($overrideData['remarks']) && is_array($overrideData['remarks'])) ? $overrideData['remarks'] : [
        "interests" => $someInterests[rand(0,count($someInterests)-1)],
        "teacher" => $someRemarks[rand(0,count($someRemarks)-1)],
        "principal" => $someRemarks[rand(0,count($someRemarks)-1)]
    ],
    "grades" => [
        ["range" => "91 - 100", "grade" => "A+"],
        ["range" => "81 - 90", "grade" => "A"],
        ["range" => "71 - 80", "grade" => "B+"],
        ["range" => "61 - 70", "grade" => "B"],
        ["range" => "51 - 60", "grade" => "C"],
        ["range" => "41 - 50", "grade" => "D"],
        ["range" => "0 - 40", "grade" => "F"]
    ]
];

echo json_encode($studentData);
