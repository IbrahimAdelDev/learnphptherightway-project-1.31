<!DOCTYPE html>
<html>
    <head>
        <title>Transactions</title>
        <style>
            table {
                width: 100%;
                border-collapse: collapse;
                text-align: center;
            }

            table tr th, table tr td {
                padding: 5px;
                border: 1px #eee solid;
            }

            tfoot tr th, tfoot tr td {
                font-size: 20px;
            }

            tfoot tr th {
                text-align: right;
            }
        </style>
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Check #</th>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <!-- YOUR CODE -->
                <?php foreach ($all_transactions as $transaction): ?>
                    <tr>
                        <td><?php
                            $date = DateTime::createFromFormat('m/d/Y', $transaction[0]);
                            echo $date->format('M j, Y');
                        ?></td>
                        <td><?= $transaction[1]; ?></td>
                        <td><?= $transaction[2]; ?></td>
                        <td style="color: <?php 
                            if ($transaction[3][0] === '-') {
                                echo 'red';
                            } else {
                                echo 'green';
                            }
                        ?>"><?= $transaction[3]; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total Income:</th>
                    <td><!-- YOUR CODE -->
                        $<?= $total_income ?>
                    </td>
                </tr>
                <tr>
                    <th colspan="3">Total Expense:</th>
                    <td><!-- YOUR CODE -->
                        $<?= $total_expense ?>
                    </td>
                </tr>
                <tr>
                    <th colspan="3">Net Total:</th>
                    <td><!-- YOUR CODE -->
                        $<?= $net_total ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </body>
</html>
