<?php
class FPDF {
    function __construct(){}
    function AddPage(){}
    function SetFont($a,$b,$c){}
    function Cell($w,$h,$txt='',$b=0,$ln=0,$align=''){}
    function Ln($h=0){}
    function Image($file,$x=null,$y=null,$w=0){}
    function Output($dest='I',$name='doc.pdf'){
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.$name.'"');
        echo "PDF generation placeholder. Install full FPDF from http://www.fpdf.org/ for real PDFs.";
    }
}
?>