<?php

require_once('../TCPDF/tcpdf.php');
require_once __DIR__ . '/../classes/database.php';

$obj = new Database;

$id = intval($_GET['id']);
$data = $obj->getInvoiceData($id);

$invoice = $data['invoice'];
$items   = $data['items'];

$isPdf = true;

/* create pdf */
$pdf = new TCPDF();

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Invoice System');
$pdf->SetTitle('Invoice');

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$pdf->SetMargins(10,10,10);
$pdf->AddPage();

/* capture html */
ob_start();
?>

<div style="font-family: helvetica; font-size:14px; color:#333;">

<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e0e0e0;">

<tr>
<td style="background-color:#0f172a; padding:28px 36px; color:#ffffff;">
<table width="100%">
<tr>

<td width="50%">
<span style="font-size:26px; font-weight:bold; letter-spacing:2px; color:#e2e8f0;">
INVOICE
</span>
</td>

<td width="50%" align="right" style="font-size:13px; color:#94a3b8;">
<strong style="color:#e2e8f0;">Invoice ID:</strong> <?php echo $invoice['invoice_id']; ?><br>
<strong style="color:#e2e8f0;">Date:</strong> <?php echo $invoice['created_at']; ?>
</td>

</tr>
</table>
</td>
</tr>

<tr>
<td style="padding:40px;">

<table width="100%">
<tr>

<td width="50%" valign="top">

<div style="font-size:11px; color:#94a3b8; margin-bottom:8px; font-weight:bold;">
FROM
</div>

<div style="font-weight:bold; font-size:16px; color:#1e293b;">
<?php echo $invoice['company_name']; ?>
</div>

<div style="font-size:13px; color:#64748b;">
<?php echo $invoice['company_address']; ?><br>
<?php echo $invoice['company_email']; ?>
</div>

</td>

<td width="50%" valign="top" align="right">

<div style="font-size:11px; color:#94a3b8; margin-bottom:8px; font-weight:bold;">
BILL TO
</div>

<div style="font-weight:bold; font-size:16px; color:#1e293b;">
<?php echo $invoice['customer_name']; ?>
</div>

<div style="font-size:13px; color:#64748b;">
<?php echo $invoice['customer_address']; ?><br>
<?php echo $invoice['customer_email']; ?>
</div>

</td>

</tr>
</table>

<br><br>

<table width="100%" cellpadding="10" border="1" style="border-color:#e2e8f0;">

<tr style="background-color:#0f172a; color:#ffffff; font-weight:bold; font-size:12px;">
<td style="border-color:#1e293b;">Description</td>
<td width="100" style="border-color:#1e293b;">Quantity</td>
<td width="120" align="right" style="border-color:#1e293b;">Unit Price</td>
</tr>

<?php foreach($items as $k): ?>

<tr>
<td style="border-color:#e2e8f0; color:#334155;"><?php echo $k['description']; ?></td>
<td style="border-color:#e2e8f0; color:#334155;"><?php echo $k['qty']; ?></td>
<td align="right" style="border-color:#e2e8f0; color:#334155;"><?php echo number_format($k['unit_price'],2); ?></td>
</tr>

<?php endforeach; ?>

</table>

<br><br>

<table width="100%">
<tr>

<td width="60%"></td>

<td width="40%">

<table width="100%" cellpadding="10" style="background-color:#f8fafc; border:1px solid #e2e8f0;">

<tr>
<td style="color:#64748b;">Total Tax</td>
<td align="right" style="color:#334155; font-weight:600;">
<?php echo number_format($invoice['total_tax'],2); ?>
</td>
</tr>

<tr>
<td style="color:#64748b;">Shipping</td>
<td align="right" style="color:#334155;">Free</td>
</tr>

<tr style="background-color:#0f172a; color:#ffffff;">
<td style="font-weight:bold; font-size:15px;">
Grand Total
</td>

<td align="right" style="font-weight:bold; font-size:15px;">
<?php echo number_format($invoice['total_amount'],2); ?>
</td>

</tr>

</table>

</td>

</tr>
</table>

</td>
</tr>

</table>

</div>

<?php

$html = ob_get_clean();


$pdf->writeHTML($html, true, false, true, false, '');

/* Save PDF */
$filename = 'invoice_'.$invoice['invoice_id'].'.pdf';
$filepath = __DIR__ . '/../pdfs_folder/' . $filename;
/* save pdf for sharing */
$pdf->Output($filepath, 'F');

/* force download */
$pdf->Output('invoice_'.$invoice['invoice_id'].'.pdf', 'D');