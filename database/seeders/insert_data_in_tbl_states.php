<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class insert_data_in_tbl_states extends Seeder{
    /**
     * Run the database seeds.
     */
    public function run(): void{
      $tbl_states = array(
    array('country_id' => '97', 'NAME' => 'Andhra Pradesh', 'state_code' => '28', 'state_sort_code' => 'AP', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Assam', 'state_code' => '18', 'state_sort_code' => 'AS', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Arunachal Pradesh', 'state_code' => '12', 'state_sort_code' => 'AR', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Bihar', 'state_code' => '10', 'state_sort_code' => 'BR', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Jammu & Kashmir', 'state_code' => '1', 'state_sort_code' => 'JK', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Kerala', 'state_code' => '32', 'state_sort_code' => 'KL', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Madhya Pradesh', 'state_code' => '23', 'state_sort_code' => 'MP', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Maharashtra', 'state_code' => '27', 'state_sort_code' => 'MH', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Manipur', 'state_code' => '14', 'state_sort_code' => 'MN', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Meghalaya', 'state_code' => '17', 'state_sort_code' => 'ML', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Mizoram', 'state_code' => '15', 'state_sort_code' => 'MZ', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Nagaland', 'state_code' => '13', 'state_sort_code' => 'NL', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Odisha', 'state_code' => '21', 'state_sort_code' => 'OD', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Rajasthan', 'state_code' => '8', 'state_sort_code' => 'RJ', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Sikkim', 'state_code' => '11', 'state_sort_code' => 'SK', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Tamil Nadu', 'state_code' => '33', 'state_sort_code' => 'TN', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Tripura', 'state_code' => '16', 'state_sort_code' => 'TR', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Pondicherry', 'state_code' => '34', 'state_sort_code' => 'PY', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Lakshdweep', 'state_code' => '31', 'state_sort_code' => 'LD', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Daman & Diu', 'state_code' => '25', 'state_sort_code' => 'DD', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Dadra & Nagar Haveli', 'state_code' => '26', 'state_sort_code' => 'DN', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Chandigarh', 'state_code' => '4', 'state_sort_code' => 'CH', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Andaman & Nicobar', 'state_code' => '35', 'state_sort_code' => 'AN', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Uttarakhand', 'state_code' => '5', 'state_sort_code' => 'UK', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Jharkhand', 'state_code' => '20', 'state_sort_code' => 'JH', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Chattisgarh', 'state_code' => '22', 'state_sort_code' => 'CG', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Delhi', 'state_code' => '7', 'state_sort_code' => 'DL', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Punjab', 'state_code' => '3', 'state_sort_code' => 'PB', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Karnataka', 'state_code' => '29', 'state_sort_code' => 'KA', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Gujarat', 'state_code' => '24', 'state_sort_code' => 'GJ', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Uttar Pradesh', 'state_code' => '9', 'state_sort_code' => 'UP', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Haryana', 'state_code' => '6', 'state_sort_code' => 'HR', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Goa', 'state_code' => '30', 'state_sort_code' => 'GA', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'West Bengal', 'state_code' => '19', 'state_sort_code' => 'WB', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Himachal Pradesh', 'state_code' => '2', 'state_sort_code' => 'HP', 'STATUS' => '1'),
    array('country_id' => '97', 'NAME' => 'Telangana', 'state_code' => '36', 'state_sort_code' => 'TG', 'STATUS' => '1')
);

        DB::table("tbl_states")->insert($tbl_states);
    }
}
