<?php
require_once __DIR__ . '/../classes/database.php';
$obj = new Database;

$id = intval($_GET['id']);
$data = $obj->getInvoiceData($id);

$invoice = $data['invoice'];
$items   = $data['items'];
$isPdf = isset($isPdf) && $isPdf;
?>

<div style="font-family: helvetica; font-size:14px; color:#333;">

    <!-- OUTER WRAPPER -->
    <table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e0e0e0;">

        <!-- TOP DARK BAR -->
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

        <!-- BODY CONTENT -->
        <tr>
            <td style="padding:40px;">

                <!-- FROM / BILL TO -->
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td width="50%" valign="top">
                            <div style="font-size:11px; text-transform:uppercase; color:#94a3b8; letter-spacing:1.5px; margin-bottom:8px; font-weight:bold;">
                                From
                            </div>
                            <div style="font-weight:bold; font-size:16px; margin-bottom:6px; color:#1e293b;">
                                <?php echo $invoice['company_name']; ?>
                            </div>
                            <div style="font-size:13px; color:#64748b; line-height:1.6;">
                                <?php echo $invoice['company_address']; ?><br>
                                <?php echo $invoice['company_email']; ?>
                            </div>
                        </td>

                        <td width="50%" valign="top" align="right">
                            <div style="font-size:11px; text-transform:uppercase; color:#94a3b8; letter-spacing:1.5px; margin-bottom:8px; font-weight:bold;">
                                Bill To
                            </div>
                            <div style="font-weight:bold; font-size:16px; margin-bottom:6px; color:#1e293b;">
                                <?php echo $invoice['customer_name']; ?>
                            </div>
                            <div style="font-size:13px; color:#64748b; line-height:1.6;">
                                <?php echo $invoice['customer_address']; ?><br>
                                <?php echo $invoice['customer_email']; ?>
                            </div>
                        </td>
                    </tr>
                </table>

                <br><br>

                <!-- ITEMS TABLE -->
                <table width="100%" cellpadding="10" cellspacing="0" border="1" style="border-collapse:collapse; font-size:13px; border-color:#e2e8f0;">
                    <tr style="background-color:#0f172a; color:#ffffff; font-weight:bold; font-size:12px; text-transform:uppercase; letter-spacing:0.5px;">
                        <td style="border-color:#1e293b;">Description</td>
                        <td width="100" style="border-color:#1e293b;">Quantity</td>
                        <td width="120" align="right" style="border-color:#1e293b;">Unit Price</td>
                    </tr>

                    <?php foreach($items as $k): ?>
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="border-color:#e2e8f0; color:#334155;"><?php echo $k['description']; ?></td>
                        <td style="border-color:#e2e8f0; color:#334155;"><?php echo $k['qty']; ?></td>
                        <td align="right" style="border-color:#e2e8f0; color:#334155;"><?php echo number_format($k['unit_price'],2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>

                <br><br>

                <!-- TOTAL SECTION -->
                <table width="100%">
                    <tr>
                        <td width="60%"></td>
                        <td width="40%">
                            <table width="100%" cellpadding="10" cellspacing="0" style="background-color:#f8fafc; border:1px solid #e2e8f0; font-size:13px;">
                                <tr>
                                    <td style="color:#64748b;">Total Tax</td>
                                    <td align="right" style="color:#334155; font-weight:600;"><?php echo number_format($invoice['total_tax'],2); ?></td>
                                </tr>
                                <tr>
                                    <td style="color:#64748b;">Shipping</td>
                                    <td align="right" style="color:#334155;">Free</td>
                                </tr>
                                <tr style="background-color:#0f172a; color:#ffffff;">
                                    <td style="font-weight:bold; font-size:15px;">Grand Total</td>
                                    <td align="right" style="font-weight:bold; font-size:15px;">
                                        ₹<?php echo number_format($invoice['total_amount'],2); ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <br><br><br>

                <!-- DOWNLOAD / SEND BUTTONS -->
                <?php if(!$isPdf): ?>
                <div style="text-align:center; margin-top:40px;">
                    <a href="pages/invo_temp_pdf.php?id=<?php echo $invoice['invoice_id']; ?>"
                       style="display:inline-block; padding:12px 28px; background-color:#0f172a; color:#fff; text-decoration:none; font-weight:bold; font-size:14px; margin-right:12px; border-radius:10px;">
                       Download Invoice
                    </a>

                    <button type="button" id="btn" style="display:inline-block; padding:12px 28px; background-color:#6366f1; color:#fff; text-decoration:none; font-weight:bold; font-size:14px; border:none; border-radius:10px; cursor:pointer;">
                        Send Invoice
                    </button>
                </div>

                <script>
                    const shareButton = document.querySelector('#btn');

                    if (navigator.share) {
                        shareButton.addEventListener('click', async () => {
                            try {
                                await fetch("pages/invo_temp_pdf.php?id=<?php echo $invoice['invoice_id']; ?>");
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
                <?php endif; ?>

            </td>
        </tr>
    </table>
</div>