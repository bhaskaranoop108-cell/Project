<?php
require_once __DIR__ . '/../classes/database.php';
$obj = new Database;

$id = intval($_GET['id']);
$data = $obj->getInvoiceData($id);

$invoice = $data['invoice'];
$items = $data['items'];
 $isPdf = isset($isPdf) && $isPdf; 

?>
<table width="100%" cellpadding="0" cellspacing="0" style="font-family:Helvetica, Arial, sans-serif; font-size:14px; color:#111;">
    <!-- Header Banner -->
    <tr>
        <td>
            <table width="100%" cellpadding="20" cellspacing="0" style="background-color:#4f46e5; color:#ffffff;">
                <tr>
                    <td width="70%">
                        <span style="font-size:30px; font-weight:700; letter-spacing:1px;">INVOICE</span><br>
                        <span style="opacity:0.85; font-size:14px;"><?php echo $invoice['company_name']; ?></span>
                    </td>
                    <td width="30%" align="right">
                        <strong style="font-size:18px;">#<?php echo $invoice['invoice_id']; ?></strong><br>
                        <span style="opacity:0.85; font-size:13px;"><?php echo $invoice['created_at']; ?></span>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Spacing -->
    <tr><td height="20"></td></tr>

    <!-- Billing Section -->
    <tr>
        <td>
            <table width="100%" cellpadding="10" cellspacing="0">
                <tr>
                    <!-- From -->
                    <td width="48%" valign="top">
                        <table width="100%" cellpadding="10" cellspacing="0" style="background-color:#f8fafc; border:1px solid #e2e8f0;">
                            <tr><td style="font-size:11px; color:#94a3b8; text-transform:uppercase; letter-spacing:1.5px; font-weight:bold;">From</td></tr>
                            <tr><td style="font-weight:bold; color:#1e293b; font-size:15px;"><?php echo $invoice['company_name']; ?></td></tr>
                            <tr><td style="color:#64748b; font-size:13px;"><?php echo $invoice['company_address']; ?></td></tr>
                            <tr><td style="color:#64748b; font-size:13px;"><?php echo $invoice['company_email']; ?></td></tr>
                        </table>
                    </td>

                    <td width="4%"></td>

                    <!-- Bill To -->
                    <td width="48%" valign="top">
                        <table width="100%" cellpadding="10" cellspacing="0" style="background-color:#f8fafc; border:1px solid #e2e8f0;">
                            <tr><td style="font-size:11px; color:#94a3b8; text-transform:uppercase; letter-spacing:1.5px; font-weight:bold;">Bill To</td></tr>
                            <tr><td style="font-weight:bold; color:#1e293b; font-size:15px;"><?php echo $invoice['customer_name']; ?></td></tr>
                            <tr><td style="color:#64748b; font-size:13px;"><?php echo $invoice['customer_address']; ?></td></tr>
                            <tr><td style="color:#64748b; font-size:13px;"><?php echo $invoice['customer_email']; ?></td></tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Spacing -->
    <tr><td height="20"></td></tr>

    <!-- Items Table -->
    <tr>
        <td>
            <table width="100%" cellpadding="10" cellspacing="0" border="1" style="border-collapse:collapse; border-color:#e2e8f0;">
                <thead>
                    <tr style="background-color:#4f46e5; color:#ffffff; font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:0.5px;">
                        <th align="left" style="border-color:#4338ca; padding:12px;">Description</th>
                        <th width="60" align="center" style="border-color:#4338ca; padding:12px;">Qty</th>
                        <th width="120" align="right" style="border-color:#4338ca; padding:12px;">Price</th>
                        <th width="120" align="right" style="border-color:#4338ca; padding:12px;">Total</th>
                    </tr>
                </thead>
                <tbody>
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
                        <td style="border-color:#e2e8f0; color:#334155; padding:10px;"><?php echo $k['description']; ?></td>
                        <td align="center" style="border-color:#e2e8f0; color:#334155; padding:10px;"><?php echo $qty; ?></td>
                        <td align="right" style="border-color:#e2e8f0; color:#334155; padding:10px;"><?php echo number_format($price,2); ?></td>
                        <td align="right" style="border-color:#e2e8f0; font-weight:600; color:#1e293b; padding:10px;"><?php echo number_format($final_item_total,2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </td>
    </tr>

    <!-- Spacing before totals -->
    <tr><td height="40"></td></tr>

    <!-- Totals Section -->
    <tr>
        <td>
            <table width="35%" align="right" cellpadding="10" cellspacing="0" style="background-color:#0f172a; color:#ffffff;">
                <tr>
                    <td style="color:#94a3b8; font-size:13px;">Tax</td>
                    <td align="right" style="font-size:14px;"><?php echo number_format($invoice['total_tax'],2); ?></td>
                </tr>
                <tr>
                    <td colspan="2"><hr style="border:0; border-top:1px solid rgba(255,255,255,0.15);"></td>
                </tr>
                <tr>
                    <td style="font-weight:700; font-size:16px;">Total</td>
                    <td align="right" style="font-weight:700; font-size:16px;"><?php echo number_format($invoice['total_amount'],2); ?></td>
                </tr>
            </table>
        </td>
    </tr>

</table>
         <?php if(!$isPdf): ?>
                <div style="text-align:center; margin-top:60px;">
                    <a href="pages/invo_temp2_pdf.php?id=<?php echo $invoice['invoice_id']; ?>"
                      style="display:inline-block; padding:12px 28px; background-color:#1e293b; color:#fff; text-decoration:none; font-weight:bold; font-size:14px; margin-right:12px; border-radius:10px;">
                      Download Invoice
                    </a>

                   
                    <button type="button" id="btn" style="display:inline-block; padding:12px 28px; background-color:#4f46e5; color:#fff; text-decoration:none; font-weight:bold; font-size:14px; border:none; border-radius:10px; cursor:pointer;">
                        Send Invoice
                    </button>
                </div>

                <script>
                    const shareButton = document.querySelector('#btn');

                    if (navigator.share) {
                        shareButton.addEventListener('click', async () => {
                            try {
                                await fetch("pages/invo_temp2_pdf.php?id=<?php echo $invoice['invoice_id']; ?>");
                                const response = await fetch("pdfs_folder/invoice_<?php echo $invoice['invoice_id']; ?>.pdf");
                                const blob = await response.blob();
                                const file = new File(
                                    [blob],
                                    "invoice_<?php echo $invoice['invoice_id']; ?>.pdf",
                                    { type: "application/pdf" }
                                );
                                await navigator.share({
                                    title: "Invoice",
                                    text: "Please find attached invoice",
                                    files: [file]
                                });
                            } catch (err) {
                                console.error("Sharing error:", err);
                            }
                        });
                    }
                </script>
                </div>
        <?php endif; ?>