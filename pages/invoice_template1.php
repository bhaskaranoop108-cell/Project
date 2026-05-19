    <?php
    require_once __DIR__ . '/../classes/database.php';
    $obj = new Database;

    $id = intval($_GET['id']);
    $data = $obj->getInvoiceData($id);

    $invoice = $data['invoice'];
    $items = $data['items'];
    $isPdf = isset($isPdf) && $isPdf; 

    ?>

    <div style="max-width:900px; margin:30px auto; font-family:Helvetica, Arial, sans-serif; font-size:14px; color:#333;">

        <div style="background:#ffffff; padding:40px; border:1px solid #e2e8f0;">

            <!-- Header -->
            <div style="border-bottom:3px solid #6366f1; padding-bottom:20px; margin-bottom:30px;">

                <table width="100%">
                    <tr>
                        <td width="60%">
                            <div style="font-size:22px; font-weight:bold; color:#1e293b;">
                                <?php echo $invoice['company_name'] ?>
                            </div>
                            <div style="margin-top:5px; line-height:1.6; color:#64748b; font-size:13px;">
                                <?php echo $invoice['company_address'] ?><br>
                                <?php echo $invoice['company_email'] ?>
                            </div>
                        </td>

                        <td width="40%" align="right">
                            <div style="font-size:18px; font-weight:bold; color:#6366f1;">
                                Invoice #<?php echo $invoice['invoice_id'] ?>
                            </div>
                            <div style="margin-top:5px; color:#64748b; font-size:13px;">
                                <?php echo $invoice['created_at'] ?>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Bill To -->
            <div style="margin-bottom:25px;">
                <div style="font-size:11px; font-weight:bold; color:#94a3b8; margin-bottom:5px; text-transform:uppercase; letter-spacing:1.5px;">
                    BILL TO
                </div>
                <div style="font-size:15px; font-weight:bold; color:#1e293b;">
                    <?php echo $invoice['customer_name'] ?>
                </div>
                <div style="margin-top:3px; color:#64748b; font-size:13px;">
                    <?php echo $invoice['customer_address'] ?>
                </div>
            </div>
            <!-- Items Table -->
            <table width="100%" cellpadding="10" cellspacing="0" border="0" style="border-collapse:collapse; margin-top:10px;">

                <thead>
                    <tr style="background:#1e293b; color:#ffffff;">
                        <th align="left" style="border-bottom:2px solid #334155; font-size:12px; text-transform:uppercase; letter-spacing:0.5px; padding:12px;">
                            Description
                        </th>
                        <th width="80" align="center" style="border-bottom:2px solid #334155; font-size:12px; text-transform:uppercase; letter-spacing:0.5px; padding:12px;">
                            Qty
                        </th>
                        <th width="120" align="right" style="border-bottom:2px solid #334155; font-size:12px; text-transform:uppercase; letter-spacing:0.5px; padding:12px;">
                            Price
                        </th>
                        <th width="120" align="right" style="border-bottom:2px solid #334155; font-size:12px; text-transform:uppercase; letter-spacing:0.5px; padding:12px;">
                            Total
                        </th>
                    </tr>
                </thead>

                <tbody>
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
                        <td style="border-bottom:1px solid #f1f5f9; color:#334155; padding:12px;">
                            <?php echo $k['description'] ?>
                        </td>

                        <td align="center" style="border-bottom:1px solid #f1f5f9; color:#334155; padding:12px;">
                            <?php echo $qty ?>
                        </td>

                        <td align="right" style="border-bottom:1px solid #f1f5f9; color:#334155; padding:12px;">
                            <?php echo number_format($price,2) ?>
                        </td>

                        <td align="right" style="border-bottom:1px solid #f1f5f9; font-weight:bold; color:#1e293b; padding:12px;">
                            <?php echo number_format($final_item_total,2) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <br>
            <!-- Totals -->
            <div style="margin-top:35px;">

                <table width="40%" border="0" align="left" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">

                    <tr>
                        <td style="border:1px solid #e2e8f0; font-size:12px; font-weight:bold; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; background:#f8fafc;">
                            Tax
                        </td>
                        <td align="right" style="border:1px solid #e2e8f0; font-size:14px; color:#334155; background:#f8fafc;">
                            <?php echo number_format($invoice['total_tax'],2); ?>
                        </td>
                    </tr>

                    <tr style="background:#6366f1; color:#ffffff;">
                        <td style="border:1px solid #6366f1; font-size:13px; font-weight:bold;">
                            Grand Total
                        </td>
                        <td align="right" style="border:1px solid #6366f1; font-size:16px; font-weight:bold;">
                            ₹<?php echo number_format($invoice['total_amount'],2); ?>
                        </td>
                    </tr>

                </table>
            </div>
            <?php if(!$isPdf): ?>
                    <div style="text-align:center; margin-top:120px;">
                        <a href="pages/invo_temp1_pdf.php?id=<?php echo $invoice['invoice_id']; ?>"
                        style="display:inline-block; padding:12px 28px; background-color:#1e293b; color:#fff; text-decoration:none; font-weight:bold; font-size:14px; margin-right:12px; border-radius:10px;">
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
                                await fetch("pages/invo_temp1_pdf.php?id=<?php echo $invoice['invoice_id']; ?>");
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


        </div>
    </div>