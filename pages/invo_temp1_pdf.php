<?php

require_once('../tcpdf/tcpdf.php');
require_once __DIR__ . '/../classes/database.php';

$obj = new Database;

$id = intval($_GET['id']);
$data = $obj->getInvoiceData($id);

$invoice = $data['invoice'];
$items = $data['items'];

$isPdf = true;

/* create pdf */
$pdf = new TCPDF();

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Invoice System');
$pdf->SetTitle('Invoice');

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$pdf->SetMargins(15,15,15);
$pdf->AddPage();

/* capture html */
ob_start();
?>

<div style="font-family:Helvetica, Arial, sans-serif; font-size:14px; color:#333;">

<div style="padding:40px; border:1px solid #e2e8f0;">

<table width="100%">
<tr>
<td width="60%">
<div style="font-size:22px; font-weight:bold; color:#1e293b;">
<?php echo $invoice['company_name'] ?>
</div>

<div style="margin-top:5px; color:#64748b; font-size:13px;">
<?php echo $invoice['company_address'] ?><br>
<?php echo $invoice['company_email'] ?>
</div>
</td>

<td width="40%" align="right">

<div style="font-size:18px; font-weight:bold; color:#6366f1;">
Invoice #<?php echo $invoice['invoice_id'] ?>
</div>

<div style="color:#64748b; font-size:13px;">
<?php echo $invoice['created_at'] ?>
</div>

</td>
</tr>
</table>

<br><br>

<div style="font-size:11px; font-weight:bold; color:#94a3b8; text-transform:uppercase; letter-spacing:1.5px;">
BILL TO
</div>

<div style="font-size:15px; font-weight:bold; color:#1e293b;">
<?php echo $invoice['customer_name'] ?>
</div>

<div style="color:#64748b; font-size:13px;">
<?php echo $invoice['customer_address'] ?>
</div>

<br><br>

<table width="100%" cellpadding="10" border="1" style="border-color:#e2e8f0;">

<tr style="background-color:#1e293b; color:#ffffff; font-size:12px;">
<th align="left" style="border-color:#334155;">Description</th>
<th width="80" align="center" style="border-color:#334155;">Qty</th>
<th width="120" align="right" style="border-color:#334155;">Price</th>
<th width="120" align="right" style="border-color:#334155;">Total</th>
</tr>

<?php foreach($items as $k):

$qty = $k['qty'];
$price = $k['unit_price'];
$cgst = $k['cgst'];
$sgst = $k['sgst'];

$basic_total = $qty * $price;
$cgst_amount = $basic_total * ($cgst / 100);
$sgst_amount = $basic_total * ($sgst / 100);
$final_item_total = $basic_total + $cgst_amount + $sgst_amount;

?>

<tr>

<td style="border-color:#e2e8f0; color:#334155;"><?php echo $k['description'] ?></td>

<td align="center" style="border-color:#e2e8f0; color:#334155;">
<?php echo $qty ?>
</td>

<td align="right" style="border-color:#e2e8f0; color:#334155;">
<?php echo number_format($price,2) ?>
</td>

<td align="right" style="border-color:#e2e8f0; font-weight:bold; color:#1e293b;">
<?php echo number_format($final_item_total,2) ?>
</td>

</tr>

<?php endforeach; ?>

</table>

<br><br>

<table width="40%" cellpadding="10">

<tr>
<td style="border:1px solid #e2e8f0; font-weight:bold; color:#64748b; background:#f8fafc; font-size:12px; text-transform:uppercase;">
Tax
</td>

<td align="right" style="border:1px solid #e2e8f0; color:#334155; background:#f8fafc;">
<?php echo number_format($invoice['total_tax'],2); ?>
</td>
</tr>

<tr style="background-color:#6366f1; color:#ffffff;">

<td style="border:1px solid #6366f1; font-weight:bold; font-size:13px;">
Grand Total
</td>

<td align="right" style="border:1px solid #6366f1; font-weight:bold; font-size:16px;">
<?php echo number_format($invoice['total_amount'],2); ?>
</td>

</tr>

</table>

</div>
</div>

<?php

$html = ob_get_clean();

$pdf->writeHTML($html, true, false, true, false, '');
$filename = 'invoice_'.$invoice['invoice_id'].'.pdf';
$filepath = __DIR__ . '/../pdfs_folder/' . $filename;

$pdf->Output($filepath,'F');

$pdf->Output('invoice_'.$invoice['invoice_id'].'.pdf', 'D');