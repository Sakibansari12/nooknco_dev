<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PropertyBooking;
use App\Mail\BookingInvoiceEmail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Mail;

class CreateInvoiceEmailCommand extends Command{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'CreateInvoiceEmailCommandJob';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create invoice of booking order';
    /**
     * Execute the console command.
     */
    public function handle(){
        set_time_limit(0);
        $currentDate = date('Y-m-d');

        try {
            $bookingList = PropertyBooking::with('property')->where('status', 'paid')->where('booking_from', '!=', 'ru')->where('booking_status', 'paid')->where('checkout_date', $currentDate)->whereNull('invoice_no')->get();
            foreach($bookingList as $detail){
                $totalPriceInWords = convertNumberToIndianCurrencyWords($detail->payable_amount);
                $invoice_no = 'VRF/2024/00'.getInvoiceSerialNo();
                $sac = '123321';
                $pdf = Pdf::loadView('frontend.invoice', compact('detail', 'totalPriceInWords', 'sac', 'invoice_no'));
                
                $detail->invoice_serial_no  = getInvoiceSerialNo();
                $detail->invoice_no = $invoice_no;
                $detail->invoice  = $invoice_no;
                $detail->save();

                $fileName = 'invoice'.$detail->booking_id.'.pdf';
                $pdf->save(public_path('invoice/'.$fileName))->stream($fileName);

                $data = array(
                    'mailData'=>$detail,
                    'type'=>'customer',
                    'attachment' => public_path('invoice/'.$fileName), // path to your file
                    'attachment_name' => $fileName,
                    'attachment_mime' => 'application/pdf'
                );
                $guestDetail = json_decode($detail->customer_detail);
                Mail::to($guestDetail->email)->send(new BookingInvoiceEmail($data));
                if(setting()->booking_manager_email){
                    Mail::to(setting()->booking_manager_email)->send(new BookingInvoiceEmail($data));
                } 
            }
        }
        catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
