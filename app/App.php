<?php

declare(strict_types = 1);

// Your Code
$files = scandir(FILES_PATH);

function is_csv_file(string $filename): bool {
  return pathinfo($filename, PATHINFO_EXTENSION) === 'csv';
}

function read_csv_file(string $filepath): array {
  $rows = [];
  $file = fopen($filepath, 'r');
  if ($file === false) {
    return $rows;
  }
  while (($data = fgetcsv($file)) !== false) {
    $rows[] = $data;
  }
  fclose($file);
  return $rows;
}

function calc_total_income(array $transactions): float {
  $total = 0.0;
  foreach ($transactions as $transaction) {
    if ($transaction[3][0] === '-') {
      continue;
    } else {
      $transaction[3] = str_replace(['$', ','], '', $transaction[3]);
    }
    $amount = (float) $transaction[3];
    if ($amount > 0) {
      $total += $amount;
    }
  }
  return $total;
}

function calc_total_expense(array $transactions): float {
  $total = 0.0;
  foreach ($transactions as $transaction) {
    if ($transaction[3][0] === '-') {
      $transaction[3] = str_replace(['$', '-', ','], '', $transaction[3]);
    } else {
      continue;
    }
    $amount = (float) $transaction[3];
    $amount = -$amount;
    if ($amount < 0) {
      $total += $amount;
    }
  }
  return $total;
}

function handle_data(array $files): array {
  $all_transactions = [];
  foreach ($files as $file) {
    if (!is_dir($file) && is_csv_file($file)) {
      $filepath = FILES_PATH . $file;
      $transactions = read_csv_file($filepath);
      array_push($all_transactions, ...$transactions);
    }
  }
  return $all_transactions;
}

$all_transactions = handle_data($files);
array_shift($all_transactions);

$total_income = calc_total_income($all_transactions);
$total_expense = calc_total_expense($all_transactions);
$net_total = $total_income + $total_expense;