<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportDonations extends Controller
{
    // Download every donation as a CSV file.
    public function __invoke(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Donor', 'Email', 'Amount', 'Method', 'Received on']);

            foreach (Donation::latest('received_on')->get() as $donation) {
                fputcsv($out, [$donation->donor_name, $donation->email, $donation->amount, $donation->method, $donation->received_on->toDateString()]);
            }

            fclose($out);
        }, 'donations.csv');
    }
}
