<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <style>
    @page {
        size: 592.4409pt 422.3622pt;
        /* 21cm x 15cm */
        margin: 10px;
        /* safe margin */
    }

    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .addr_title {
        font-size: 12px;
        font-family: arial;
    }

    .print_container {
        width: 710px;
        margin: 45px auto 0 auto;
    }
    </style>
</head>

<body>
    <?php foreach ($all as $i => $data): ?>
    <div class="print_container" style="<?= ($i == count($all)-1) ? '' : 'page-break-after:always' ?>">
        <table width="100%" class="addr_title">
            <tr>
                <td width="30%">&nbsp;</td>
                <td style="font-weight:bold" colspan="2">DD-26, SECTOR 1, SALTLAKE, KOLKATA-700064<br>
                    ENROLMENT CERTIFICATE CUM IDENTITY CARD</td>
                <td width="10%" rowspan="5" align="center"><span style="letter-spacing:1.2px"><?= $data['ApplicationNo']??"" ?></span><br><img
                        width="80" src="<?= $data['photoPath'] ?>" style="margin-top:3px"><br>
                    <img width="90" height="20" src="<?= $data['signaturePath']??"" ?>" style="margin-top:3px">
                </td>
            </tr>
            <tr>
                <td>ENROLMENT NO : <strong><?= $data['EnrolementNo']??"" ?></strong></td>
                <td colspan="2">ACADEMIC YEAR : <strong><?= $data['academicsessionyear']??"" ?></strong></td>
            </tr>
            <tr>
                <td>NAME : <strong><?= $data['Name']??"" ?></strong></td>
                <td colspan="2"></td>
            </tr>
            <tr>
                <td>GENDER : <strong><?= $data['Gender']??"" ?></strong></td>
                <td>CATEGORY : <strong><?= $data['Category']??"" ?></strong></td>
                <td>ABC ID : <strong><?= $data['ABCID']??"" ?></strong></td>
            </tr>
            <tr>
                <td>GUARDIAN NAME : <strong><?= $data['GuardianName']??"" ?></strong></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td colspan="4">ADDRESS : <strong><?= $data['Address']??"" ?></strong></td>
            </tr>
            <tr>
                <td>LSC CODE : <strong><?= $data['CenterCode']??"" ?></strong></td>
                <td>MOBILE NO : <strong><?= $data['mobileno']??"" ?></strong></td>
                <td>DOB : <strong><?= $data['DOB']??"" ?></strong></td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td colspan="4">LSC NAME : <strong><?= $data['CenterName']??"" ?></strong></td>
            </tr>
            <tr>
                <td colspan="4"><strong>Admitted to Under Graduate Degree Programme [<?= $data['enrolmentsubtype']??"" ?>] and Enrolled as a Learner of
                        this University for Academic Session <?= $data['Session']??"" ?> with following subjects :</strong></td>
            </tr>
            <tr>
                <td colspan="4">Honours Subject : <strong><?= $data['honours']??"" ?></strong></td>
            </tr>
            <tr>
                <td colspan="4">GE Courses : <strong>GE 1 [<?= $data['Sem1GEpaper']??"" ?>], GE 2 [<?= $data['Sem2GEpaper']??"" ?>], GE 3 [<?= $data['Sem3GEpaper']??"" ?>], GE 4 [<?= $data['Sem4GEpaper']??"" ?>]</strong></td>
            </tr>
            <tr>
                <td colspan="4">AECC Courses : <strong>AECC 1 [<?= $data['Sem1AECC1']??"" ?>] and AECC 2 [<?= $data['Sem2AECC2']??"" ?>]</strong></td>
            </tr>
            <tr>
                <td colspan="4">DSE : <strong>DSE 1 [<?= $data['Sem5DSE1']??"" ?>], DSE 2 [<?= $data['Sem5DSE2']??"" ?>], DSE 3 [<?= $data['Sem5DSE3']??"" ?>], DSE 4 [<?= $data['Sem5DSE4']??"" ?>]</strong></td>
            </tr>
            <tr>
                <td colspan="4">SEC : <strong>SEC 1 [<?= $data['Sem3SEC1']??"" ?>] and SEC 2 [<?= $data['Sem4SEC2']??"" ?>]</strong></td>
            </tr>
            <tr>
                <td colspan="4"><em>N.B: Above information is based on online inputs as provided by the learner.</em>
                </td>
            </tr>
            <tr>
                <td>Date of Enrolment :<?= date('d F, Y',strtotime($data['DateOfEnrolment']))??"" ?></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td style="text-align:center"><img width="90" src="<?= $data['signaturePath']??"" ?>" style="margin-top:3px"></td>
            </tr>
            <tr>
                <td width="35%">Date of Issue (Rectified Certificate) : <?= $data['DateOfIssue']??"" ?></td>
                <td width="35%">(Valid Upto Academic Year, 2029-2030 Subject to Annual Studentship Renewal)</td>
                <td>&nbsp;</td>
                <td style="text-align:center"><span style="letter-spacing:1.5px">REGISTRAR</span><br>( Add&rsquo;l Charge )</td>
            </tr>
        </table>
    </div>
    <?php endforeach; ?>
</body>

</html>