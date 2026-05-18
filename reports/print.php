<?php
require_once '../vendor/autoload.php';

require_once '../controllers/laboratory.controller.php';
require_once '../models/laboratory.model.php';

class LaboratoryList {
    public function printLabList() {
        $laboratory = (new ControllerLaboratory)->ctrLaboratoryList();

        $pdf = new TCPDF();
        $pdf->setPrintHeader(false);
        $pdf->SetMargins(10, 10, 10);
        // $pdf->AddPage();
        $pdf->AddPage('L');

        $html = '
            <h1>Lab Assay List</h1>
            <table border="1" cellpadding="5">
                <thead>
                    <tr style="background-color:#f2f2f2;">
                        <th width="60"><b>Code</b></th>
                        <th width="60"><b>Abbr</b></th>
                        <th width="140"><b>Description</b></th>
                        <th width="140"><b>Category</b></th>
                        <th width="60"><b>Type</b></th>
                        <th width="60"><b>Result</b></th>
                        <th width="120"><b>Specimen</b></th>
                        <th width="60"><b>Unit</b></th>
                        <th width="60"><b>Price</b></th>
                    </tr>
                </thead>
                <tbody>
        ';

        foreach ($laboratory as $value) {
            $html .= '
                <tr>
                    <td width="60">'.$value["code"].'</td>
                    <td width="60">'.$value["abbr"].'</td>
                    <td width="140">'.$value["description"].'</td>
                    <td width="140">'.$value["category"].'</td>
                    <td width="60">'.$value["atype"].'</td>
                    <td width="60">'.$value["result"].'</td>
                    <td width="120">'.$value["specimen"].'</td>
                    <td width="60">'.$value["unit"].'</td>
                    <td width="60">'.$value["price"].'</td>
                </tr>
            ';
        }

        $html .= '
                </tbody>
            </table>
        ';

        // Print once
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('laboratory.pdf', 'I');
    }
}

$lab_list = new LaboratoryList();
$lab_list->printLabList();