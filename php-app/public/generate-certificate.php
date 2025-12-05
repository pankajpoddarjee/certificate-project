<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/connection.php';
ini_set('memory_limit', '2048M');  // or 1024M
ini_set('max_execution_time', 300); // 5 minutes
set_time_limit(300);
use Dompdf\Dompdf;
use Dompdf\Options;

/* ----------------------------------------------------------
   CHECK TAGIFY POST INPUT
----------------------------------------------------------- */
if (!isset($_POST['enrollments']) || trim($_POST['enrollments']) === "") {
    die("No enrollments received!");
}

$raw = $_POST['enrollments'];
$tags = json_decode($raw, true);

if (!is_array($tags) || empty($tags)) {
    die("Invalid Tagify input!");
}

$enrollNumbers = array_map(fn($t) => trim($t['value']), $tags);


/* ----------------------------------------------------------
   FETCH RECORDS FROM SQL SERVER
----------------------------------------------------------- */
$placeholders = implode(",", array_fill(0, count($enrollNumbers), "?"));

$sql = "

SELECT academicsessionyear, appyear, ('JULY ' +' '+ academicsessionyear) as [Session], 
(academicsessionyear +' - ' +convert(varchar,(cast(academicsessionyear as int)+1) )) as [AcademicYear],
 regno as EnrolementNo, sm.applicationno as ApplicationNo, ltrim(rtrim(UPPER(name))) as Name,
  ltrim(rtrim(UPPER(guardianname))) as GuardianName, ltrim(rtrim(UPPER(sex))) as Gender, 
  ltrim(rtrim(UPPER(category))) as Category, mobileno, isnull(ABCID,'') as ABCID,  
   ltrim(rtrim(UPPER(permanentaddress)))+ ', PIN : '+permanentAddressPinNo as Address,
centrecode as CenterCode, centrename as CenterName, 
enrolmentsubtype,
convert(varchar,(cast(academicsessionyear as int)+coursevalidityYr) )+'-'+convert(varchar,(cast(academicsessionyear as int)+coursevalidityYr+1)) as coursevalidityYr,
 
(ltrim(rtrim(UPPER(electivesubject)))+' ['+subcode+']') as ElectiveSubject, 
(case ltrim(rtrim(UPPER(AOCSubID))) 
 when 'AOC1' then 'AOC-1' 
 when 'AOC2' then 'AOC-2'  
 when 'AOC3' then 'AOC-3' 
 else ltrim(rtrim(UPPER(AOCSubID)))
end+ ' ['+ ltrim(rtrim(UPPER(AOCSub)))+']') as AOCSubject,
(isnull(sub1.SubsidiarySubjectCode,'') +' ['+ ltrim(rtrim(UPPER(isnull(sub1.SubsidiarySubjectName,''))))+']') as SubsidiarySubject, 

ISNULL(cd1.GEPaper,'') as Sem1GEpaper , ISNULL(cd1.AECC1,'') as Sem1AECC1, ISNULL(cd2.GEPaper,'') as Sem2GEpaper, ISNULL(cd2.AECC2,'')  as Sem2AECC2, 
ISNULL(cd3.GEPaper,'') as Sem3GEpaper,ISNULL(cd3.SEC1,'') as Sem3SEC1, ISNULL(cd4.GEPaper,'') as Sem4GEpaper, ISNULL(cd4.SEC2,'') as Sem4SEC2, ISNULL(cd5.DSE1,'') as Sem5DSE1, 
ISNULL(cd5.DSE2,'') as Sem5DSE2, ISNULL(cd6.DSE3,'') as Sem6DSE3, ISNULL(cd6.DSE4,'')  as Sem6DSE4,

(dobDD+ '-' + dobMM +'-' + dobYY) as DOB, enrolmentphotoPath as photoPath, enrolmentsignaturePath as signaturePath, 
enrolmentdate AS DateOfEnrolment, dateofissue AS DateOfIssue, isnull(dateofissuerectified,'') as dateofissuerectified

 FROM studentmaster sm
LEFT JOIN subjectmaster sub on sub.subjectid=sm.subcode
LEFT JOIN SubsidiarySubjectPaperMaster sub1 on sub1.SubsidiarySubjectNameinStudentmater=sm.subsidiarysubject

LEFT JOIN mappingtable mt ON mt.centreid=sm.centrecode and mt.subjectid=sm.subcode 
LEFT JOIN districtmaster dm ON dm.districtid=mt.districtid 
LEFT JOIN courseDetail cd1 ON cd1.applicationNo=sm.applicationno and  cd1.semester=1
LEFT JOIN courseDetail cd2 ON cd2.applicationNo=sm.applicationno and  cd2.semester=2
LEFT JOIN courseDetail cd3 ON cd3.applicationNo=sm.applicationno and  cd3.semester=3
LEFT JOIN courseDetail cd4 ON cd4.applicationNo=sm.applicationno and  cd4.semester=4
LEFT JOIN courseDetail cd5 ON cd5.applicationNo=sm.applicationno and  cd5.semester=5
LEFT JOIN courseDetail cd6 ON cd6.applicationNo=sm.applicationno and  cd6.semester=6 
WHERE regno is not NULL and regno IN ($placeholders) Order By regno;


 --WHERE regno is not NULL and sm.centrecode='A-02' AND subcode<>'EPA' Order By regno;
 --WHERE regno is not NULL and  sm.subcode='NEC' Order By regno;
 --WHERE regno IN (252002110001) Order By regno  ;


";

//$sql = "SELECT * FROM students WHERE enrolment_no IN ($placeholders)";
$stmt = $dbConn->prepare($sql);

$stmt->execute($enrollNumbers);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

//print_r($records); die;

if (!$records) {
    die("No matching records found in database!");
}


/* ----------------------------------------------------------
   FIX PHOTO + SIGN PATHS
----------------------------------------------------------- */
function base64img($path) {
    if (!file_exists($path)) return "";
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    return "data:image/$ext;base64," . base64_encode(file_get_contents($path));
}

$uploads = __DIR__ . "/uploads/";
//echo $uploads ; die;
foreach ($records as &$r) {
    $p = trim($r['photoPath'] ?? '');
    $s = trim($r['signaturePath'] ?? '');

    $photoPath = $uploads . "photo/" . ($p ?: "photo-sample.jpg");
    $signPath  = $uploads . "sign/"  . ($s ?: "sign-sample.jpg");

    $r['photoPath'] = base64img($photoPath);
    $r['signaturePath']  = base64img($signPath);
}
unset($r);


/* ----------------------------------------------------------
   LOAD CERTIFICATE TEMPLATE
----------------------------------------------------------- */
$all = $records;

ob_start();
include __DIR__ . "/certificate.php";
$html = ob_get_clean();


/* ----------------------------------------------------------
   RENDER PDF
----------------------------------------------------------- */
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('defaultFont', 'Arial');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper([0, 0, 595.28, 425.20]); // 21cm x 15cm
$dompdf->render();

$dompdf->stream("certificates.pdf", ["Attachment" => false]);
exit;
