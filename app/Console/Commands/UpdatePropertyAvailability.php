<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TblHome;
use App\Models\RuPropertyAvailability;

use App\helper\MasterHelper;
use Illuminate\Support\Carbon;

class UpdatePropertyAvailability extends Command{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'propertyAvailabilityJob';

    /**
     * The console command description.
     */
    protected $description = 'Change property availability in RU';

    /**
     * Execute the console command.
     */
    public function handle(){
        set_time_limit(0);

        try {
            $i = 360;

            $date_from = Carbon::today()->toDateString();
            $date_to = Carbon::today()->addDays($i)->toDateString();

            $ru_property_ids = TblHome::whereNotNull('ru_property_id')
                ->pluck('ru_property_id');

            $username = config('ru.RU_USER_NAME');
            $password = config('ru.RU_PASSWORD');
 
            if ($ru_property_ids->isNotEmpty()) {
                foreach ($ru_property_ids as $property_id) {
                    $xmlReq = "<Pull_ListPropertyAvailabilityCalendar_RQ>
                        <Authentication>
                            <UserName>{$username}</UserName>
                            <Password>{$password}</Password>
                        </Authentication>
                        <PropertyID>{$property_id}</PropertyID>
                        <DateFrom>{$date_from}</DateFrom>
                        <DateTo>{$date_to}</DateTo>
                    </Pull_ListPropertyAvailabilityCalendar_RQ>";

                    $response = MasterHelper::makeXmlRequest($xmlReq);

                    if (!empty($response['data']['PropertyCalendar']['CalDay'])) {
                        $calendarDays = $response['data']['PropertyCalendar']['CalDay'];
                        $rows = [];

                        foreach ($calendarDays as $day) {
                            $rows[] = [
                                'availability_date' => $day['@attributes']['Date'],
                                'ru_property_id'    => $property_id,
                                'is_available'      => ($day['IsBlocked'] === 'true') ? 'no' : 'yes',
                            ];
                        }
                        
                        if (!empty($rows)) {
                            $lastDate = end($rows)['availability_date'];
                            $nextDate = \Carbon\Carbon::parse($lastDate)->addDay()->toDateString();
                            $rows[] = [
                                'availability_date' => $nextDate,
                                'ru_property_id'    => $property_id,
                                'is_available'      => 'no',
                            ];
                        }
                        // Efficient batch insert or update
                        RuPropertyAvailability::where('ru_property_id', $property_id)->forceDelete();
                        RuPropertyAvailability::upsert(
                            $rows,
                            ['availability_date', 'ru_property_id'],
                            ['is_available']
                        );
                    }
                }
            }
            $this->info('Property availability updated successfully.');
        }
        catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}
