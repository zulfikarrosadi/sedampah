<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class VerifyMidtransSignature extends Command
{
  protected $signature = 'midtrans:verify-signature
                            {payload? : Raw JSON payload string (or pass --file)}
                            {--file= : Path to a JSON file containing the webhook payload}';

  protected $description = 'Verify config("midtrans.server_key") against a raw Midtrans webhook JSON payload';

  public function handle(): int
  {
    $raw = $this->option('file')
      ? @file_get_contents((string) $this->option('file'))
      : $this->argument('payload');

    if ($raw === false || empty($raw)) {
      $this->error('Provide a JSON payload argument or a valid --file path.');
      return self::INVALID;
    }

    $data = json_decode((string) $raw, true);
    if (!is_array($data)) {
      $this->error('Invalid JSON: ' . json_last_error_msg());
      return self::INVALID;
    }

    $orderId = (string) ($data['order_id'] ?? '');
    $statusCode = (string) ($data['status_code'] ?? '');
    $grossAmount = (string) ($data['gross_amount'] ?? '');
    $received = (string) ($data['signature_key'] ?? '');
    $serverKey = (string) config('midtrans.server_key');
    $secretKey = (string) config('midtrans.signature_secret_key');

    if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $received === '') {
      $this->error('Payload is missing one of: order_id, status_code, gross_amount, signature_key.');
      return self::INVALID;
    }

    $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $secretKey);
    $matches = hash_equals($expected, $received);

    $this->table(
      ['Field', 'Value'],
      [
        ['merchant_id', (string) ($data['merchant_id'] ?? 'n/a')],
        ['order_id', $orderId],
        ['status_code', $statusCode],
        ['gross_amount', $grossAmount],
        ['key_prefix', substr($serverKey, 0, 12) . '... (' . strlen($serverKey) . ' chars)'],
        ['key_trimmed', $serverKey === trim($serverKey) ? 'yes' : 'NO (whitespace detected)'],
        ['received', $received],
        ['expected', $expected],
      ]
    );

    if ($matches) {
      $this->info('MATCH: MIDTRANS_SERVER_KEY matches the payload signature.');
      return self::SUCCESS;
    }

    $this->error('MISMATCH: MIDTRANS_SERVER_KEY does NOT match the payload signature.');
    return self::FAILURE;
  }
}
