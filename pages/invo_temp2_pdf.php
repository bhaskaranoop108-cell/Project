<?php

require_once('../tcpdf/tcpdf.php');
require_once __DIR__ . '/../classes/database.php';

$obj = new Database;

$id = intval($_GET['id']);
$data = $obj->getInvoiceData($id);

$invoice = $data['invoice'];
$items   = $data['items'];

$isPdf = true;

/* Create PDF */
$pdf = new TCPDF();

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Invoice System');
$pdf->SetTitle('Invoice');

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$pdf->SetMargins(10,10,10);
$pdf->AddPage();

/* Capture HTML */
ob_start();
?>

<table width="100%" cellpadding="0" cellspacing="0" style="font-family:Helvetica, Arial, sans-serif; font-size:14px; color:#111;">

<tr>
<td>

<table width="100%" cellpadding="20" cellspacing="0" style="background-color:#4f46e5; color:#ffffff;">
<tr>

<td width="70%">
<span style="font-size:30px; font-weight:700; letter-spacing:1px;">INVOICE</span><br>
<span style="font-size:14px;"><?php echo $invoice['company_name']; ?></span>
</td>

<td width="30%" align="right">
<strong style="font-size:18px;">#<?php echo $invoice['invoice_id']; ?></strong><br>
<span style="font-size:13px;"><?php echo $invoice['created_at']; ?></span>
</td>

</tr>
</table>

</td>
</tr>

<tr><td height="20"></td></tr>

<tr>
<td>

<table width="100%">
<tr>

<td width="48%" valign="top">

<table width="100%" cellpadding="10" style="background-color:#f8fafc; border:1px solid #e2e8f0;">
<tr><td style="font-size:11px; color:#94a3b8; font-weight:bold;">FROM</td></tr>
<tr><td style="font-weight:bold; color:#1e293b; font-size:15px;"><?php echo $invoice['company_name']; ?></td></tr>
<tr><td style="color:#64748b; font-size:13px;"><?php echo $invoice['company_address']; ?></td></tr>
<tr><td style="color:#64748b; font-size:13px;"><?php echo $invoice['company_email']; ?></td></tr>
</table>

</td>

<td width="4%"></td>

<td width="48%" valign="top">

<table width="100%" cellpadding="10" style="background-color:#f8fafc; border:1px solid #e2e8f0;">
<tr><td style="font-size:11px; color:#94a3b8; font-weight:bold;">BILL TO</td></tr>
<tr><td style="font-weight:bold; color:#1e293b; font-size:15px;"><?php echo $invoice['customer_name']; ?></td></tr>
<tr><td style="color:#64748b; font-size:13px;"><?php echo $invoice['customer_address']; ?></td></tr>
<tr><td style="color:#64748b; font-size:13px;"><?php echo $invoice['customer_email']; ?></td></tr>
</table>

</td>

</tr>
</table>

</td>
</tr>

<tr><td height="20"></td></tr>

<tr>
<td>

<table width="100%" cellpadding="10" border="1" style="border-color:#e2e8f0;">

<tr style="background-color:#4f46e5; color:#ffffff; font-weight:bold; font-size:12px;">
<td style="border-color:#4338ca;">Description</td>
<td width="60" align="center" style="border-color:#4338ca;">Qty</td>
<td width="120" align="right" style="border-color:#4338ca;">Price</td>
<td width="120" align="right" style="border-color:#4338ca;">Total</td>
</tr>

<?php foreach($items as $k):

$qty = $k['qty'];
$price = $k['unit_price'];
$cgst = $k['cgst'];
$sgst = $k['sgst'];

$basic_total = $qty * $price;
$cgst_amount = $basic_total * ($cgst/100);
$sgst_amount = $basic_total * ($sgst/100);
$final_item_total = $basic_total + $cgst_amount + $sgst_amount;

?>

<tr>

<td style="border-color:#e2e8f0; color:#334155;"><?php echo $k['description']; ?></td>

<td align="center" style="border-color:#e2e8f0; color:#334155;">
<?php echo $qty; ?>
</td>

<td align="right" style="border-color:#e2e8f0; color:#334155;">
<?php echo number_format($price,2); ?>
</td>

<td align="right" style="border-color:#e2e8f0; font-weight:bold; color:#1e293b;">
<?php echo number_format($final_item_total,2); ?>
</td>

</tr>

<?php endforeach; ?>

</table>

</td>
</tr>

<tr><td height="40"></td></tr>

<tr>
<td align="right">

<table width="35%" cellpadding="10" style="background-color:#0f172a; color:#ffffff;">

<tr>
<td style="color:#94a3b8; font-size:13px;">Tax</td>
<td align="right" style="font-size:14px;">
<?php echo number_format($invoice['total_tax'],2); ?>
</td>
</tr>

<tr>
<td style="font-weight:bold; font-size:16px;">Total</td>
<td align="right" style="font-weight:bold; font-size:16px;">
<?php echo number_format($invoice['total_amount'],2); ?>
</td>
</tr>

</table>

</td>
</tr>

</table>

<?php

$html = ob_get_clean();

$pdf->writeHTML($html, true, false, true, false, '');

/* Save PDF */
$filename = 'invoice_'.$invoice['invoice_id'].'.pdf';
$filepath = __DIR__ . '/../pdfs_folder/' . $filename;

$pdf->Output($filepath,'F');

/* Download */
$pdf->Output($filename,'D');