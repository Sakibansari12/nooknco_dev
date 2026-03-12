@extends('layout.main')
@section('content')
    <div class="cms-pages">
        <section class="section section-account fade section-bg" style="opacity: 1;">
            <div class="container">
                <div class="mb-5">
                    <h3 class="h2 mb-0">Hello, {{ $user->name }}</h3>
                    <p>Welcome to your account page. you can view all your personal data here.</p>
                </div>

                <div class="row g-5">
                    <div class="col-12 col-lg-auto">
                        <div class="list-group">
                            <a href="/my-account" class="list-group-item active">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 640 512"><!--!Font Awesome Free 6.7.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path
                                        d="M224 0a128 128 0 1 1 0 256A128 128 0 1 1 224 0zM178.3 304l91.4 0c11.8 0 23.4 1.2 34.5 3.3c-2.1 18.5 7.4 35.6 21.8 44.8c-16.6 10.6-26.7 31.6-20 53.3c4 12.9 9.4 25.5 16.4 37.6s15.2 23.1 24.4 33c15.7 16.9 39.6 18.4 57.2 8.7l0 .9c0 9.2 2.7 18.5 7.9 26.3L29.7 512C13.3 512 0 498.7 0 482.3C0 383.8 79.8 304 178.3 304zM436 218.2c0-7 4.5-13.3 11.3-14.8c10.5-2.4 21.5-3.7 32.7-3.7s22.2 1.3 32.7 3.7c6.8 1.5 11.3 7.8 11.3 14.8l0 30.6c7.9 3.4 15.4 7.7 22.3 12.8l24.9-14.3c6.1-3.5 13.7-2.7 18.5 2.4c7.6 8.1 14.3 17.2 20.1 27.2s10.3 20.4 13.5 31c2.1 6.7-1.1 13.7-7.2 17.2l-25 14.4c.4 4 .7 8.1 .7 12.3s-.2 8.2-.7 12.3l25 14.4c6.1 3.5 9.2 10.5 7.2 17.2c-3.3 10.6-7.8 21-13.5 31s-12.5 19.1-20.1 27.2c-4.8 5.1-12.5 5.9-18.5 2.4l-24.9-14.3c-6.9 5.1-14.3 9.4-22.3 12.8l0 30.6c0 7-4.5 13.3-11.3 14.8c-10.5 2.4-21.5 3.7-32.7 3.7s-22.2-1.3-32.7-3.7c-6.8-1.5-11.3-7.8-11.3-14.8l0-30.5c-8-3.4-15.6-7.7-22.5-12.9l-24.7 14.3c-6.1 3.5-13.7 2.7-18.5-2.4c-7.6-8.1-14.3-17.2-20.1-27.2s-10.3-20.4-13.5-31c-2.1-6.7 1.1-13.7 7.2-17.2l24.8-14.3c-.4-4.1-.7-8.2-.7-12.4s.2-8.3 .7-12.4L343.8 325c-6.1-3.5-9.2-10.5-7.2-17.2c3.3-10.6 7.7-21 13.5-31s12.5-19.1 20.1-27.2c4.8-5.1 12.4-5.9 18.5-2.4l24.8 14.3c6.9-5.1 14.5-9.4 22.5-12.9l0-30.5zm92.1 133.5a48.1 48.1 0 1 0 -96.1 0 48.1 48.1 0 1 0 96.1 0z" />
                                </svg>
                                <span>My Account</span>
                            </a>
                            <a href="/my-bookings" class="list-group-item list-group-item-action">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512">>
                                    <path
                                        d="M36.8 192l412.8 0c20.2-19.8 47.9-32 78.4-32c30.5 0 58.1 12.2 78.3 31.9c18.9-1.6 33.7-17.4 33.7-36.7c0-7.3-2.2-14.4-6.2-20.4L558.2 21.4C549.3 8 534.4 0 518.3 0L121.7 0c-16 0-31 8-39.9 21.4L6.2 134.7c-4 6.1-6.2 13.2-6.2 20.4C0 175.5 16.5 192 36.8 192zM384 224l-64 0 0 160-192 0 0-160-64 0 0 160 0 80c0 26.5 21.5 48 48 48l224 0c26.5 0 48-21.5 48-48l0-80 0-32 0-128zm144 16c17.7 0 32 14.3 32 32l0 48-64 0 0-48c0-17.7 14.3-32 32-32zm-80 32l0 48c-17.7 0-32 14.3-32 32l0 128c0 17.7 14.3 32 32 32l160 0c17.7 0 32-14.3 32-32l0-128c0-17.7-14.3-32-32-32l0-48c0-44.2-35.8-80-80-80s-80 35.8-80 80z" />
                                </svg>
                                <span>My Bookings</span>
                            </a>
                            <a href="/change-password" class="list-group-item list-group-item-action"><svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path
                                        d="M144 144l0 48 160 0 0-48c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192l0-48C80 64.5 144.5 0 224 0s144 64.5 144 144l0 48 16 0c35.3 0 64 28.7 64 64l0 192c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 256c0-35.3 28.7-64 64-64l16 0z" />
                                </svg> <span>Change Password</span></a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="account-box" style="max-width: 600px;">
                            <form id="profilesubmit" method="post">
                                @csrf()
                                <div class="row gx-3 mb-3">
                                    <div class="col-12 col-md">
                                        <!-- <label for="">First Name</label> -->
                                        <input type="text" class="form-control" placeholder="First Name"
                                            value="{{ $user->name ?? '' }}" name="first_name">
                                        <div class="error text-danger" id="first_name_error"></div>
                                    </div>
                                </div>
                                <div class="row gx-3 mb-3">
                                    <div class="col-12 col-md">
                                        <!-- <label for="">First Name</label> -->
                                        <input type="text" class="form-control" placeholder="Last Name"
                                            value="{{ $user->last_name ?? '' }}" name="last_name">
                                        <div class="error text-danger" id="last_name_error"></div>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <input type="email" class="form-control" placeholder="Email"
                                        value="{{ $user->email ?? '' }}" name="email" readonly>
                                    <div class="error text-danger" id="email_error"></div>
                                </div>
                                {{-- <div class="form-group mb-3">
                                    <input type="text" class="form-control" placeholder="Phone Number"
                                        value="{{ $user->mobile_no ?? '' }}" readonly>
                                </div> --}}
                                <div class="col-12">
                                    <div class="row mb-3">
                                        <div class="col-auto">
                                            <select name="country_code" id="country_code" class="form-control country_code" style="width:100%;">
                                                @php
                                                
                                                    $countries = [
                                                        ["code" => "91", "name" => "India (+91)", "countryCode" => "IN"],
                                                        ["code" => "47", "name" => "Norway (+47)", "countryCode" => "GB"],
                                                        ["code" => "44", "name" => "UK (+44)", "countryCode" => "US"],
                                                        ["code" => "213", "name" => "Algeria (+213)", "countryCode" => "DZ"],
                                                        ["code" => "376", "name" => "Andorra (+376)", "countryCode" => "AD"],
                                                        ["code" => "244", "name" => "Angola (+244)", "countryCode" => "AO"],
                                                        ["code" => "1264", "name" => "Anguilla (+1264)", "countryCode" => "AI"],
                                                        ["code" => "1268", "name" => "Antigua & Barbuda (+1268)", "countryCode" => "AG"],
                                                        ["code" => "54", "name" => "Argentina (+54)", "countryCode" => "AR"],
                                                        ["code" => "374", "name" => "Armenia (+374)", "countryCode" => "AM"],
                                                        ["code" => "297", "name" => "Aruba (+297)", "countryCode" => "AW"],
                                                        ["code" => "61", "name" => "Australia (+61)", "countryCode" => "AU"],
                                                        ["code" => "43", "name" => "Austria (+43)", "countryCode" => "AT"],
                                                        ["code" => "994", "name" => "Azerbaijan (+994)", "countryCode" => "AZ"],
                                                        ["code" => "1242", "name" => "Bahamas (+1242)", "countryCode" => "BS"],
                                                        ["code" => "973", "name" => "Bahrain (+973)", "countryCode" => "BH"],
                                                        ["code" => "880", "name" => "Bangladesh (+880)", "countryCode" => "BD"],
                                                        ["code" => "1246", "name" => "Barbados (+1246)", "countryCode" => "BB"],
                                                        ["code" => "375", "name" => "Belarus (+375)", "countryCode" => "BY"],
                                                        ["code" => "32", "name" => "Belgium (+32)", "countryCode" => "BE"],
                                                        ["code" => "501", "name" => "Belize (+501)", "countryCode" => "BZ"],
                                                        ["code" => "229", "name" => "Benin (+229)", "countryCode" => "BJ"],
                                                        ["code" => "1441", "name" => "Bermuda (+1441)", "countryCode" => "BM"],
                                                        ["code" => "975", "name" => "Bhutan (+975)", "countryCode" => "BT"],
                                                        ["code" => "591", "name" => "Bolivia (+591)", "countryCode" => "BO"],
                                                        ["code" => "387", "name" => "Bosnia Herzegovina (+387)", "countryCode" => "BA"],
                                                        ["code" => "267", "name" => "Botswana (+267)", "countryCode" => "BW"],
                                                        ["code" => "55", "name" => "Brazil (+55)", "countryCode" => "BR"],
                                                        ["code" => "673", "name" => "Brunei (+673)", "countryCode" => "BN"],
                                                        ["code" => "359", "name" => "Bulgaria (+359)", "countryCode" => "BG"],
                                                        ["code" => "226", "name" => "Burkina Faso (+226)", "countryCode" => "BF"],
                                                        ["code" => "257", "name" => "Burundi (+257)", "countryCode" => "BI"],
                                                        ["code" => "855", "name" => "Cambodia (+855)", "countryCode" => "KH"],
                                                        ["code" => "237", "name" => "Cameroon (+237)", "countryCode" => "CM"],
                                                        ["code" => "1", "name" => "Canada (+1)", "countryCode" => "CA"],
                                                        ["code" => "238", "name" => "Cape Verde Islands (+238)", "countryCode" => "CV"],
                                                        ["code" => "1345", "name" => "Cayman Islands (+1345)", "countryCode" => "KY"],
                                                        ["code" => "236", "name" => "Central African Republic (+236)", "countryCode" => "CF"],
                                                        ["code" => "56", "name" => "Chile (+56)", "countryCode" => "CL"],
                                                        ["code" => "86", "name" => "China (+86)", "countryCode" => "CN"],
                                                        ["code" => "57", "name" => "Colombia (+57)", "countryCode" => "CO"],
                                                        ["code" => "269", "name" => "Comoros (+269)", "countryCode" => "KM"],
                                                        ["code" => "242", "name" => "Congo (+242)", "countryCode" => "CG"],
                                                        ["code" => "682", "name" => "Cook Islands (+682)", "countryCode" => "CK"],
                                                        ["code" => "506", "name" => "Costa Rica (+506)", "countryCode" => "CR"],
                                                        ["code" => "385", "name" => "Croatia (+385)", "countryCode" => "HR"],
                                                        ["code" => "53", "name" => "Cuba (+53)", "countryCode" => "CU"],
                                                        ["code" => "90392", "name" => "Cyprus North (+90392)", "countryCode" => "CY"],
                                                        ["code" => "357", "name" => "Cyprus South (+357)", "countryCode" => "CY"],
                                                        ["code" => "42", "name" => "Czech Republic (+42)", "countryCode" => "CZ"],
                                                        ["code" => "45", "name" => "Denmark (+45)", "countryCode" => "DK"],
                                                        ["code" => "253", "name" => "Djibouti (+253)", "countryCode" => "DJ"],
                                                        ["code" => "1809", "name" => "Dominica (+1809)", "countryCode" => "DM"],
                                                        ["code" => "1809", "name" => "Dominican Republic (+1809)", "countryCode" => "DO"],
                                                        ["code" => "593", "name" => "Ecuador (+593)", "countryCode" => "EC"],
                                                        ["code" => "20", "name" => "Egypt (+20)", "countryCode" => "EG"],
                                                        ["code" => "503", "name" => "El Salvador (+503)", "countryCode" => "SV"],
                                                        ["code" => "240", "name" => "Equatorial Guinea (+240)", "countryCode" => "GQ"],
                                                        ["code" => "291", "name" => "Eritrea (+291)", "countryCode" => "ER"],
                                                        ["code" => "372", "name" => "Estonia (+372)", "countryCode" => "EE"],
                                                        ["code" => "251", "name" => "Ethiopia (+251)", "countryCode" => "ET"],
                                                        ["code" => "500", "name" => "Falkland Islands (+500)", "countryCode" => "FK"],
                                                        ["code" => "298", "name" => "Faroe Islands (+298)", "countryCode" => "FO"],
                                                        ["code" => "679", "name" => "Fiji (+679)", "countryCode" => "FJ"],
                                                        ["code" => "358", "name" => "Finland (+358)", "countryCode" => "FI"],
                                                        ["code" => "33", "name" => "France (+33)", "countryCode" => "FR"],
                                                        ["code" => "594", "name" => "French Guiana (+594)", "countryCode" => "GF"],
                                                        ["code" => "689", "name" => "French Polynesia (+689)", "countryCode" => "PF"],
                                                        ["code" => "241", "name" => "Gabon (+241)", "countryCode" => "GA"],
                                                        ["code" => "220", "name" => "Gambia (+220)", "countryCode" => "GM"],
                                                        ["code" => "7880", "name" => "Georgia (+7880)", "countryCode" => "GE"],
                                                        ["code" => "49", "name" => "Germany (+49)", "countryCode" => "DE"],
                                                        ["code" => "233", "name" => "Ghana (+233)", "countryCode" => "GH"],
                                                        ["code" => "350", "name" => "Gibraltar (+350)", "countryCode" => "GI"],
                                                        ["code" => "30", "name" => "Greece (+30)", "countryCode" => "GR"],
                                                        ["code" => "299", "name" => "Greenland (+299)", "countryCode" => "GL"],
                                                        ["code" => "1473", "name" => "Grenada (+1473)", "countryCode" => "GD"],
                                                        ["code" => "590", "name" => "Guadeloupe (+590)", "countryCode" => "GP"],
                                                        ["code" => "671", "name" => "Guam (+671)", "countryCode" => "GU"],
                                                        ["code" => "502", "name" => "Guatemala (+502)", "countryCode" => "GT"],
                                                        ["code" => "224", "name" => "Guinea (+224)", "countryCode" => "GN"],
                                                        ["code" => "245", "name" => "Guinea - Bissau (+245)", "countryCode" => "GW"],
                                                        ["code" => "592", "name" => "Guyana (+592)", "countryCode" => "GY"],
                                                        ["code" => "509", "name" => "Haiti (+509)", "countryCode" => "HT"],
                                                        ["code" => "504", "name" => "Honduras (+504)", "countryCode" => "HN"],
                                                        ["code" => "852", "name" => "Hong Kong (+852)", "countryCode" => "HK"],
                                                        ["code" => "36", "name" => "Hungary (+36)", "countryCode" => "HU"],
                                                        ["code" => "354", "name" => "Iceland (+354)", "countryCode" => "IS"],
                                                        ["code" => "62", "name" => "Indonesia (+62)", "countryCode" => "ID"],
                                                        ["code" => "98", "name" => "Iran (+98)", "countryCode" => "IR"],
                                                        ["code" => "964", "name" => "Iraq (+964)", "countryCode" => "IQ"],
                                                        ["code" => "353", "name" => "Ireland (+353)", "countryCode" => "IE"],
                                                        ["code" => "972", "name" => "Israel (+972)", "countryCode" => "IL"],
                                                        ["code" => "39", "name" => "Italy (+39)", "countryCode" => "IT"],
                                                        ["code" => "1876", "name" => "Jamaica (+1876)", "countryCode" => "JM"],
                                                        ["code" => "81", "name" => "Japan (+81)", "countryCode" => "JP"],
                                                        ["code" => "962", "name" => "Jordan (+962)", "countryCode" => "JO"],
                                                        ["code" => "7", "name" => "Kazakhstan (+7)", "countryCode" => "KZ"],
                                                        ["code" => "254", "name" => "Kenya (+254)", "countryCode" => "KE"],
                                                        ["code" => "686", "name" => "Kiribati (+686)", "countryCode" => "KI"],
                                                        ["code" => "850", "name" => "Korea North (+850)", "countryCode" => "KP"],
                                                        ["code" => "82", "name" => "Korea South (+82)", "countryCode" => "KR"],
                                                        ["code" => "965", "name" => "Kuwait (+965)", "countryCode" => "KW"],
                                                        ["code" => "996", "name" => "Kyrgyzstan (+996)", "countryCode" => "KG"],
                                                        ["code" => "856", "name" => "Laos (+856)", "countryCode" => "LA"],
                                                        ["code" => "371", "name" => "Latvia (+371)", "countryCode" => "LV"],
                                                        ["code" => "961", "name" => "Lebanon (+961)", "countryCode" => "LB"],
                                                        ["code" => "266", "name" => "Lesotho (+266)", "countryCode" => "LS"],
                                                        ["code" => "231", "name" => "Liberia (+231)", "countryCode" => "LR"],
                                                        ["code" => "218", "name" => "Libya (+218)", "countryCode" => "LY"],
                                                        ["code" => "417", "name" => "Liechtenstein (+417)", "countryCode" => "LI"],
                                                        ["code" => "370", "name" => "Lithuania (+370)", "countryCode" => "LT"],
                                                        ["code" => "352", "name" => "Luxembourg (+352)", "countryCode" => "LU"],
                                                        ["code" => "853", "name" => "Macao (+853)", "countryCode" => "MO"],
                                                        ["code" => "389", "name" => "Macedonia (+389)", "countryCode" => "MK"],
                                                        ["code" => "261", "name" => "Madagascar (+261)", "countryCode" => "MG"],
                                                        ["code" => "265", "name" => "Malawi (+265)", "countryCode" => "MW"],
                                                        ["code" => "60", "name" => "Malaysia (+60)", "countryCode" => "MY"],
                                                        ["code" => "960", "name" => "Maldives (+960)", "countryCode" => "MV"],
                                                        ["code" => "223", "name" => "Mali (+223)", "countryCode" => "ML"],
                                                        ["code" => "356", "name" => "Malta (+356)", "countryCode" => "MT"],
                                                        ["code" => "692", "name" => "Marshall Islands (+692)", "countryCode" => "MH"],
                                                        ["code" => "596", "name" => "Martinique (+596)", "countryCode" => "MQ"],
                                                        ["code" => "222", "name" => "Mauritania (+222)", "countryCode" => "MR"],
                                                        ["code" => "269", "name" => "Mayotte (+269)", "countryCode" => "YT"],
                                                        ["code" => "52", "name" => "Mexico (+52)", "countryCode" => "MX"],
                                                        ["code" => "691", "name" => "Micronesia (+691)", "countryCode" => "FM"],
                                                        ["code" => "373", "name" => "Moldova (+373)", "countryCode" => "MD"],
                                                        ["code" => "377", "name" => "Monaco (+377)", "countryCode" => "MC"],
                                                        ["code" => "976", "name" => "Mongolia (+976)", "countryCode" => "MN"],
                                                        ["code" => "1664", "name" => "Montserrat (+1664)", "countryCode" => "MS"],
                                                        ["code" => "212", "name" => "Morocco (+212)", "countryCode" => "MA"],
                                                        ["code" => "258", "name" => "Mozambique (+258)", "countryCode" => "MZ"],
                                                        ["code" => "95", "name" => "Myanmar (+95)", "countryCode" => "MN"],
                                                        ["code" => "264", "name" => "Namibia (+264)", "countryCode" => "NA"],
                                                        ["code" => "674", "name" => "Nauru (+674)", "countryCode" => "NR"],
                                                        ["code" => "977", "name" => "Nepal (+977)", "countryCode" => "NP"],
                                                        ["code" => "31", "name" => "Netherlands (+31)", "countryCode" => "NL"],
                                                        ["code" => "687", "name" => "New Caledonia (+687)", "countryCode" => "NC"],
                                                        ["code" => "64", "name" => "New Zealand (+64)", "countryCode" => "NZ"],
                                                        ["code" => "505", "name" => "Nicaragua (+505)", "countryCode" => "NI"],
                                                        ["code" => "227", "name" => "Niger (+227)", "countryCode" => "NE"],
                                                        ["code" => "234", "name" => "Nigeria (+234)", "countryCode" => "NG"],
                                                        ["code" => "683", "name" => "Niue (+683)", "countryCode" => "NU"],
                                                        ["code" => "672", "name" => "Norfolk Islands (+672)", "countryCode" => "NF"],
                                                        ["code" => "670", "name" => "Northern Marianas (+670)", "countryCode" => "NP"],
                                                        ["code" => "47", "name" => "Norway (+47)", "countryCode" => "NO"],
                                                        ["code" => "968", "name" => "Oman (+968)", "countryCode" => "OM"],
                                                        ["code" => "680", "name" => "Palau (+680)", "countryCode" => "PW"],
                                                        ["code" => "507", "name" => "Panama (+507)", "countryCode" => "PA"],
                                                        ["code" => "675", "name" => "Papua New Guinea (+675)", "countryCode" => "PG"],
                                                        ["code" => "595", "name" => "Paraguay (+595)", "countryCode" => "PY"],
                                                        ["code" => "51", "name" => "Peru (+51)", "countryCode" => "PE"],
                                                        ["code" => "63", "name" => "Philippines (+63)", "countryCode" => "PH"],
                                                        ["code" => "48", "name" => "Poland (+48)", "countryCode" => "PL"],
                                                        ["code" => "351", "name" => "Portugal (+351)", "countryCode" => "PT"],
                                                        ["code" => "1787", "name" => "Puerto Rico (+1787)", "countryCode" => "PR"],
                                                        ["code" => "974", "name" => "Qatar (+974)", "countryCode" => "QA"],
                                                        ["code" => "262", "name" => "Reunion (+262)", "countryCode" => "RE"],
                                                        ["code" => "40", "name" => "Romania (+40)", "countryCode" => "RO"],
                                                        ["code" => "7", "name" => "Russia (+7)", "countryCode" => "RU"],
                                                        ["code" => "250", "name" => "Rwanda (+250)", "countryCode" => "RW"],
                                                        ["code" => "378", "name" => "San Marino (+378)", "countryCode" => "SM"],
                                                        ["code" => "239", "name" => "Sao Tome & Principe (+239)", "countryCode" => "ST"],
                                                        ["code" => "966", "name" => "Saudi Arabia (+966)", "countryCode" => "SA"],
                                                        ["code" => "221", "name" => "Senegal (+221)", "countryCode" => "SN"],
                                                        ["code" => "381", "name" => "Serbia (+381)", "countryCode" => "CS"],
                                                        ["code" => "248", "name" => "Seychelles (+248)", "countryCode" => "SC"],
                                                        ["code" => "232", "name" => "Sierra Leone (+232)", "countryCode" => "SL"],
                                                        ["code" => "65", "name" => "Singapore (+65)", "countryCode" => "SG"],
                                                        ["code" => "421", "name" => "Slovak Republic (+421)", "countryCode" => "SK"],
                                                        ["code" => "386", "name" => "Slovenia (+386)", "countryCode" => "SI"],
                                                        ["code" => "677", "name" => "Solomon Islands (+677)", "countryCode" => "SB"],
                                                        ["code" => "252", "name" => "Somalia (+252)", "countryCode" => "SO"],
                                                        ["code" => "27", "name" => "South Africa (+27)", "countryCode" => "ZA"],
                                                        ["code" => "34", "name" => "Spain (+34)", "countryCode" => "ES"],
                                                        ["code" => "94", "name" => "Sri Lanka (+94)", "countryCode" => "LK"],
                                                        ["code" => "290", "name" => "St. Helena (+290)", "countryCode" => "SH"],
                                                        ["code" => "1869", "name" => "St. Kitts (+1869)", "countryCode" => "KN"],
                                                        ["code" => "1758", "name" => "St. Lucia (+1758)", "countryCode" => "SC"],
                                                        ["code" => "249", "name" => "Sudan (+249)", "countryCode" => "SD"],
                                                        ["code" => "597", "name" => "Suriname (+597)", "countryCode" => "SR"],
                                                        ["code" => "268", "name" => "Swaziland (+268)", "countryCode" => "SZ"],
                                                        ["code" => "46", "name" => "Sweden (+46)", "countryCode" => "SE"],
                                                        ["code" => "41", "name" => "Switzerland (+41)", "countryCode" => "CH"],
                                                        ["code" => "963", "name" => "Syria (+963)", "countryCode" => "SI"],
                                                        ["code" => "886", "name" => "Taiwan (+886)", "countryCode" => "TW"],
                                                        ["code" => "7", "name" => "Tajikstan (+7)", "countryCode" => "TJ"],
                                                        ["code" => "66", "name" => "Thailand (+66)", "countryCode" => "TH"],
                                                        ["code" => "228", "name" => "Togo (+228)", "countryCode" => "TG"],
                                                        ["code" => "676", "name" => "Tonga (+676)", "countryCode" => "TO"],
                                                        ["code" => "1868", "name" => "Trinidad & Tobago (+1868)", "countryCode" => "TT"],
                                                        ["code" => "216", "name" => "Tunisia (+216)", "countryCode" => "TN"],
                                                        ["code" => "90", "name" => "Turkey (+90)", "countryCode" => "TR"],
                                                        ["code" => "7", "name" => "Turkmenistan (+7)", "countryCode" => "TM"],
                                                        ["code" => "993", "name" => "Turkmenistan (+993)", "countryCode" => "TM"],
                                                        ["code" => "1649", "name" => "Turks & Caicos Islands (+1649)", "countryCode" => "TC"],
                                                        ["code" => "688", "name" => "Tuvalu (+688)", "countryCode" => "TV"],
                                                        ["code" => "256", "name" => "Uganda (+256)", "countryCode" => "UG"],
                                                        ["code" => "380", "name" => "Ukraine (+380)", "countryCode" => "UA"],
                                                        ["code" => "971", "name" => "United Arab Emirates (+971)", "countryCode" => "AE"],
                                                        ["code" => "598", "name" => "Uruguay (+598)", "countryCode" => "UY"],
                                                        ["code" => "7", "name" => "Uzbekistan (+7)", "countryCode" => "UZ"],
                                                        ["code" => "678", "name" => "Vanuatu (+678)", "countryCode" => "VU"],
                                                        ["code" => "379", "name" => "Vatican City (+379)", "countryCode" => "VA"],
                                                        ["code" => "58", "name" => "Venezuela (+58)", "countryCode" => "VE"],
                                                        ["code" => "84", "name" => "Vietnam (+84)", "countryCode" => "VN"],
                                                        ["code" => "1284", "name" => "Virgin Islands - British (+1284)", "countryCode" => "VG"],
                                                        ["code" => "1340", "name" => "Virgin Islands - US (+1340)", "countryCode" => "VI"],
                                                        ["code" => "681", "name" => "Wallis & Futuna (+681)", "countryCode" => "WF"],
                                                        ["code" => "969", "name" => "Yemen (North) (+969)", "countryCode" => "YE"],
                                                        ["code" => "967", "name" => "Yemen (South) (+967)", "countryCode" => "YE"],
                                                        ["code" => "260", "name" => "Zambia (+260)", "countryCode" => "ZM"],
                                                        ["code" => "263", "name" => "Zimbabwe (+263)", "countryCode" => "ZW"],
                                                    ];
                                                
                                                    foreach ($countries as $country) {
                                                        $selected = ($user->country_code == $country["code"]) ? "selected" : "";
                                                        echo "<option data-countryCode='{$country['countryCode']}' value='{$country['code']}' $selected>{$country['name']}</option>";
                                                    }
                                                
                                                @endphp
                                            </select>
                                        </div>
                                        <div class="col">
                                            <input type="number" class="form-control" name="mobile" oninput="validateLength(this)"
                                            maxlength="12" minlength="6" value="{{ $user->mobile_no ?? ''}}" placeholder="Phone Number" readonly>
                                        </div>
                                        <div class="error text-danger mt-0" id="mobile_error"></div>
                                    </div>
                                </div>
                                <div class="row g-4 mb-3">
                                    <div class="col-12 col-md">
                                        <?php
                                        $states = ['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jammu and Kashmir', 'Goa', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttarakhand', 'Uttar Pradesh', 'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli', 'Daman and Diu', 'Delhi', 'Lakshadweep', 'Puducherry'];
                                        $selectedState = $user->state ?? '';
                                        ?>
                                        <select name="state" id="state" class="form-control form-select">
                                            <option value="">Select State</option>
                                            <?php foreach ($states as $state): ?>
                                            <option value="<?= $state ?>" <?= $selectedState == $state ? 'selected' : '' ?>>
                                                <?= $state ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="error text-danger" id="state_error"></div>
                                    </div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-12 col-md">
                                        <select name="city" id="city" class="form-control form-select">
                                            {{-- <option value="">Select City</option> --}}
                                            <option value="{{$user->city ?? ''}}" {{$user->city != '' ? 'selected' : '' }}>{{$user->city ?? 'Select City'}}</option>
                                            <option value="Adilabad">Adilabad</option>
                                            <option value="Agra">Agra</option>
                                            <option value="Ahmedabad">Ahmedabad</option>
                                            <option value="Ahmednagar">Ahmednagar</option>
                                            <option value="Aizawl">Aizawl</option>
                                            <option value="Ajitgarh(Mohali)">Ajitgarh (Mohali)</option>
                                            <option value="Ajmer">Ajmer</option>
                                            <option value="Akola">Akola</option>
                                            <option value="Alappuzha">Alappuzha</option>
                                            <option value="Aligarh">Aligarh</option>
                                            <option value="Alirajpur">Alirajpur</option>
                                            <option value="Allahabad">Allahabad</option>
                                            <option value="Almora">Almora</option>
                                            <option value="Alwar">Alwar</option>
                                            <option value="Ambala">Ambala</option>
                                            <option value="AmbedkarNagar">Ambedkar Nagar</option>
                                            <option value="Amravati">Amravati</option>
                                            <option value="Amrelidistrict">Amreli district</option>
                                            <option value="Amritsar">Amritsar</option>
                                            <option value="Anand">Anand</option>
                                            <option value="Anantapur">Anantapur</option>
                                            <option value="Anantnag">Anantnag</option>
                                            <option value="Angul">Angul</option>
                                            <option value="Anjaw">Anjaw</option>
                                            <option value="Anuppur">Anuppur</option>
                                            <option value="Araria">Araria</option>
                                            <option value="Ariyalur">Ariyalur</option>
                                            <option value="Arwal">Arwal</option>
                                            <option value="AshokNagar">Ashok Nagar</option>
                                            <option value="Auraiya">Auraiya</option>
                                            <option value="Aurangabad">Aurangabad</option>
                                            <option value="Aurangabad">Aurangabad</option>
                                            <option value="Azamgarh">Azamgarh</option>
                                            <option value="Badgam">Badgam</option>
                                            <option value="Bagalkot">Bagalkot</option>
                                            <option value="Bageshwar">Bageshwar</option>
                                            <option value="Bagpat">Bagpat</option>
                                            <option value="Bahraich">Bahraich</option>
                                            <option value="Baksa">Baksa</option>
                                            <option value="Balaghat">Balaghat</option>
                                            <option value="Balangir">Balangir</option>
                                            <option value="Balasore">Balasore</option>
                                            <option value="Ballia">Ballia</option>
                                            <option value="Balrampur">Balrampur</option>
                                            <option value="Banaskantha">Banaskantha</option>
                                            <option value="Banda">Banda</option>
                                            <option value="Bandipora">Bandipora</option>
                                            <option value="BangaloreRural">Bangalore Rural</option>
                                            <option value="BangaloreUrban">Bangalore Urban</option>
                                            <option value="Banka">Banka</option>
                                            <option value="Bankura">Bankura</option>
                                            <option value="Banswara">Banswara</option>
                                            <option value="Barabanki">Barabanki</option>
                                            <option value="Baramulla">Baramulla</option>
                                            <option value="Baran">Baran</option>
                                            <option value="Bardhaman">Bardhaman</option>
                                            <option value="Bareilly">Bareilly</option>
                                            <option value="Bargarh(Baragarh)">Bargarh (Baragarh)</option>
                                            <option value="Barmer">Barmer</option>
                                            <option value="Barnala">Barnala</option>
                                            <option value="Barpeta">Barpeta</option>
                                            <option value="Barwani">Barwani</option>
                                            <option value="Bastar">Bastar</option>
                                            <option value="Basti">Basti</option>
                                            <option value="Bathinda">Bathinda</option>
                                            <option value="Beed">Beed</option>
                                            <option value="Begusarai">Begusarai</option>
                                            <option value="Belgaum">Belgaum</option>
                                            <option value="Bellary">Bellary</option>
                                            <option value="Betul">Betul</option>
                                            <option value="Bhadrak">Bhadrak</option>
                                            <option value="Bhagalpur">Bhagalpur</option>
                                            <option value="Bhandara">Bhandara</option>
                                            <option value="Bharatpur">Bharatpur</option>
                                            <option value="Bharuch">Bharuch</option>
                                            <option value="Bhavnagar">Bhavnagar</option>
                                            <option value="Bhilwara">Bhilwara</option>
                                            <option value="Bhind">Bhind</option>
                                            <option value="Bhiwani">Bhiwani</option>
                                            <option value="Bhojpur">Bhojpur</option>
                                            <option value="Bhopal">Bhopal</option>
                                            <option value="Bidar">Bidar</option>
                                            <option value="Bijapur">Bijapur</option>
                                            <option value="Bijapur">Bijapur</option>
                                            <option value="Bijnor">Bijnor</option>
                                            <option value="Bikaner">Bikaner</option>
                                            <option value="Bilaspur">Bilaspur</option>
                                            <option value="Bilaspur">Bilaspur</option>
                                            <option value="Birbhum">Birbhum</option>
                                            <option value="Bishnupur">Bishnupur</option>
                                            <option value="Bokaro">Bokaro</option>
                                            <option value="Bongaigaon">Bongaigaon</option>
                                            <option value="Boudh(Bauda)">Boudh (Bauda)</option>
                                            <option value="Budaun">Budaun</option>
                                            <option value="Bulandshahr">Bulandshahr</option>
                                            <option value="Buldhana">Buldhana</option>
                                            <option value="Bundi">Bundi</option>
                                            <option value="Burhanpur">Burhanpur</option>
                                            <option value="Buxar">Buxar</option>
                                            <option value="Cachar">Cachar</option>
                                            <option value="CentralDelhi">Central Delhi</option>
                                            <option value="Chamarajnagar">Chamarajnagar</option>
                                            <option value="Chamba">Chamba</option>
                                            <option value="Chamoli">Chamoli</option>
                                            <option value="Champawat">Champawat</option>
                                            <option value="Champhai">Champhai</option>
                                            <option value="Chandauli">Chandauli</option>
                                            <option value="Chandel">Chandel</option>
                                            <option value="Chandigarh">Chandigarh</option>
                                            <option value="Chandrapur">Chandrapur</option>
                                            <option value="Changlang">Changlang</option>
                                            <option value="Chatra">Chatra</option>
                                            <option value="Chennai">Chennai</option>
                                            <option value="Chhatarpur">Chhatarpur</option>
                                            <option value="ChhatrapatiShahujiMaharajNagar"> Chhatrapati Shahuji Maharaj
                                                Nagar </option>
                                            <option value="Chhindwara">Chhindwara</option>
                                            <option value="Chikkaballapur">Chikkaballapur</option>
                                            <option value="Chikkamagaluru">Chikkamagaluru</option>
                                            <option value="Chirang">Chirang</option>
                                            <option value="Chitradurga">Chitradurga</option>
                                            <option value="Chitrakoot">Chitrakoot</option>
                                            <option value="Chittoor">Chittoor</option>
                                            <option value="Chittorgarh">Chittorgarh</option>
                                            <option value="Churachandpur">Churachandpur</option>
                                            <option value="Churu">Churu</option>
                                            <option value="Coimbatore">Coimbatore</option>
                                            <option value="CoochBehar">Cooch Behar</option>
                                            <option value="Cuddalore">Cuddalore</option>
                                            <option value="Cuttack">Cuttack</option>
                                            <option value="DadraandNagarHaveli"> Dadra and Nagar Haveli </option>
                                            <option value="Dahod">Dahod</option>
                                            <option value="DakshinDinajpur">Dakshin Dinajpur</option>
                                            <option value="DakshinaKannada">Dakshina Kannada</option>
                                            <option value="Daman">Daman</option>
                                            <option value="Damoh">Damoh</option>
                                            <option value="Dantewada">Dantewada</option>
                                            <option value="Darbhanga">Darbhanga</option>
                                            <option value="Darjeeling">Darjeeling</option>
                                            <option value="Darrang">Darrang</option>
                                            <option value="Datia">Datia</option>
                                            <option value="Dausa">Dausa</option>
                                            <option value="Davanagere">Davanagere</option>
                                            <option value="Debagarh(Deogarh)">Debagarh (Deogarh)</option>
                                            <option value="Dehradun">Dehradun</option>
                                            <option value="Deoghar">Deoghar</option>
                                            <option value="Deoria">Deoria</option>
                                            <option value="Dewas">Dewas</option>
                                            <option value="Dhalai">Dhalai</option>
                                            <option value="Dhamtari">Dhamtari</option>
                                            <option value="Dhanbad">Dhanbad</option>
                                            <option value="Dhar">Dhar</option>
                                            <option value="Dharmapuri">Dharmapuri</option>
                                            <option value="Dharwad">Dharwad</option>
                                            <option value="Dhemaji">Dhemaji</option>
                                            <option value="Dhenkanal">Dhenkanal</option>
                                            <option value="Dholpur">Dholpur</option>
                                            <option value="Dhubri">Dhubri</option>
                                            <option value="Dhule">Dhule</option>
                                            <option value="DibangValley">Dibang Valley</option>
                                            <option value="Dibrugarh">Dibrugarh</option>
                                            <option value="DimaHasao">Dima Hasao</option>
                                            <option value="Dimapur">Dimapur</option>
                                            <option value="Dindigul">Dindigul</option>
                                            <option value="Dindori">Dindori</option>
                                            <option value="Diu">Diu</option>
                                            <option value="Doda">Doda</option>
                                            <option value="Dumka">Dumka</option>
                                            <option value="Dungapur">Dungapur</option>
                                            <option value="Durg">Durg</option>
                                            <option value="EastChamparan">East Champaran</option>
                                            <option value="EastDelhi">East Delhi</option>
                                            <option value="EastGaroHills">East Garo Hills</option>
                                            <option value="EastKhasiHills">East Khasi Hills</option>
                                            <option value="EastSiang">East Siang</option>
                                            <option value="EastSikkim">East Sikkim</option>
                                            <option value="EastSinghbhum">East Singhbhum</option>
                                            <option value="Eluru">Eluru</option>
                                            <option value="Ernakulam">Ernakulam</option>
                                            <option value="Erode">Erode</option>
                                            <option value="Etah">Etah</option>
                                            <option value="Etawah">Etawah</option>
                                            <option value="Faizabad">Faizabad</option>
                                            <option value="Faridabad">Faridabad</option>
                                            <option value="Faridkot">Faridkot</option>
                                            <option value="Farrukhabad">Farrukhabad</option>
                                            <option value="Fatehabad">Fatehabad</option>
                                            <option value="FatehgarhSahib">Fatehgarh Sahib</option>
                                            <option value="Fatehpur">Fatehpur</option>
                                            <option value="Fazilka">Fazilka</option>
                                            <option value="Firozabad">Firozabad</option>
                                            <option value="Firozpur">Firozpur</option>
                                            <option value="Gadag">Gadag</option>
                                            <option value="Gadchiroli">Gadchiroli</option>
                                            <option value="Gajapati">Gajapati</option>
                                            <option value="Ganderbal">Ganderbal</option>
                                            <option value="Gandhinagar">Gandhinagar</option>
                                            <option value="Ganganagar">Ganganagar</option>
                                            <option value="Ganjam">Ganjam</option>
                                            <option value="Garhwa">Garhwa</option>
                                            <option value="GautamBuddhNagar">Gautam Buddh Nagar</option>
                                            <option value="Gaya">Gaya</option>
                                            <option value="Ghaziabad">Ghaziabad</option>
                                            <option value="Ghazipur">Ghazipur</option>
                                            <option value="Giridih">Giridih</option>
                                            <option value="Goalpara">Goalpara</option>
                                            <option value="Godda">Godda</option>
                                            <option value="Golaghat">Golaghat</option>
                                            <option value="Gonda">Gonda</option>
                                            <option value="Gondia">Gondia</option>
                                            <option value="Gopalganj">Gopalganj</option>
                                            <option value="Gorakhpur">Gorakhpur</option>
                                            <option value="Gulbarga">Gulbarga</option>
                                            <option value="Gumla">Gumla</option>
                                            <option value="Guna">Guna</option>
                                            <option value="Guntur">Guntur</option>
                                            <option value="Gurdaspur">Gurdaspur</option>
                                            <option value="Gurgaon">Gurgaon</option>
                                            <option value="Gwalior">Gwalior</option>
                                            <option value="Hailakandi">Hailakandi</option>
                                            <option value="Hamirpur">Hamirpur</option>
                                            <option value="Hamirpur">Hamirpur</option>
                                            <option value="Hanumangarh">Hanumangarh</option>
                                            <option value="Harda">Harda</option>
                                            <option value="Hardoi">Hardoi</option>
                                            <option value="Haridwar">Haridwar</option>
                                            <option value="Hassan">Hassan</option>
                                            <option value="Haveridistrict">Haveri district</option>
                                            <option value="Hazaribag">Hazaribag</option>
                                            <option value="Hingoli">Hingoli</option>
                                            <option value="Hissar">Hissar</option>
                                            <option value="Hooghly">Hooghly</option>
                                            <option value="Hoshangabad">Hoshangabad</option>
                                            <option value="Hoshiarpur">Hoshiarpur</option>
                                            <option value="Howrah">Howrah</option>
                                            <option value="Hyderabad">Hyderabad</option>
                                            <option value="Hyderabad">Hyderabad</option>
                                            <option value="Idukki">Idukki</option>
                                            <option value="ImphalEast">Imphal East</option>
                                            <option value="ImphalWest">Imphal West</option>
                                            <option value="Indore">Indore</option>
                                            <option value="Jabalpur">Jabalpur</option>
                                            <option value="Jagatsinghpur">Jagatsinghpur</option>
                                            <option value="JaintiaHills">Jaintia Hills</option>
                                            <option value="Jaipur">Jaipur</option>
                                            <option value="Jaisalmer">Jaisalmer</option>
                                            <option value="Jajpur">Jajpur</option>
                                            <option value="Jalandhar">Jalandhar</option>
                                            <option value="Jalaun">Jalaun</option>
                                            <option value="Jalgaon">Jalgaon</option>
                                            <option value="Jalna">Jalna</option>
                                            <option value="Jalore">Jalore</option>
                                            <option value="Jalpaiguri">Jalpaiguri</option>
                                            <option value="Jammu">Jammu</option>
                                            <option value="Jamnagar">Jamnagar</option>
                                            <option value="Jamtara">Jamtara</option>
                                            <option value="Jamui">Jamui</option>
                                            <option value="Janjgir-Champa">Janjgir-Champa</option>
                                            <option value="Jashpur">Jashpur</option>
                                            <option value="Jaunpurdistrict">Jaunpur district</option>
                                            <option value="Jehanabad">Jehanabad</option>
                                            <option value="Jhabua">Jhabua</option>
                                            <option value="Jhajjar">Jhajjar</option>
                                            <option value="Jhalawar">Jhalawar</option>
                                            <option value="Jhansi">Jhansi</option>
                                            <option value="Jharsuguda">Jharsuguda</option>
                                            <option value="Jhunjhunu">Jhunjhunu</option>
                                            <option value="Jind">Jind</option>
                                            <option value="Jodhpur">Jodhpur</option>
                                            <option value="Jorhat">Jorhat</option>
                                            <option value="Junagadh">Junagadh</option>
                                            <option value="JyotibaPhuleNagar">Jyotiba Phule Nagar</option>
                                            <option value="Kabirdham(formerlyKawardha)"> Kabirdham (formerly Kawardha)
                                            </option>
                                            <option value="Kadapa">Kadapa</option>
                                            <option value="Kaimur">Kaimur</option>
                                            <option value="Kaithal">Kaithal</option>
                                            <option value="Kakinada">Kakinada</option>
                                            <option value="Kalahandi">Kalahandi</option>
                                            <option value="Kamrup">Kamrup</option>
                                            <option value="KamrupMetropolitan">Kamrup Metropolitan</option>
                                            <option value="Kanchipuram">Kanchipuram</option>
                                            <option value="Kandhamal">Kandhamal</option>
                                            <option value="Kangra">Kangra</option>
                                            <option value="Kanker">Kanker</option>
                                            <option value="Kannauj">Kannauj</option>
                                            <option value="Kannur">Kannur</option>
                                            <option value="Kanpur">Kanpur</option>
                                            <option value="KanshiRamNagar">Kanshi Ram Nagar</option>
                                            <option value="Kanyakumari">Kanyakumari</option>
                                            <option value="Kapurthala">Kapurthala</option>
                                            <option value="Karaikal">Karaikal</option>
                                            <option value="Karauli">Karauli</option>
                                            <option value="KarbiAnglong">Karbi Anglong</option>
                                            <option value="Kargil">Kargil</option>
                                            <option value="Karimganj">Karimganj</option>
                                            <option value="Karimnagar">Karimnagar</option>
                                            <option value="Karnal">Karnal</option>
                                            <option value="Karur">Karur</option>
                                            <option value="Kasaragod">Kasaragod</option>
                                            <option value="Kathua">Kathua</option>
                                            <option value="Katihar">Katihar</option>
                                            <option value="Katni">Katni</option>
                                            <option value="Kaushambi">Kaushambi</option>
                                            <option value="Kendrapara">Kendrapara</option>
                                            <option value="Kendujhar(Keonjhar)"> Kendujhar (Keonjhar) </option>
                                            <option value="Khagaria">Khagaria</option>
                                            <option value="Khammam">Khammam</option>
                                            <option value="Khandwa(EastNimar)">Khandwa (East Nimar)</option>
                                            <option value="Khargone(WestNimar)"> Khargone (West Nimar) </option>
                                            <option value="Kheda">Kheda</option>
                                            <option value="Khordha">Khordha</option>
                                            <option value="Khowai">Khowai</option>
                                            <option value="Khunti">Khunti</option>
                                            <option value="Kinnaur">Kinnaur</option>
                                            <option value="Kishanganj">Kishanganj</option>
                                            <option value="Kishtwar">Kishtwar</option>
                                            <option value="Kodagu">Kodagu</option>
                                            <option value="Koderma">Koderma</option>
                                            <option value="Kohima">Kohima</option>
                                            <option value="Kokrajhar">Kokrajhar</option>
                                            <option value="Kolar">Kolar</option>
                                            <option value="Kolasib">Kolasib</option>
                                            <option value="Kolhapur">Kolhapur</option>
                                            <option value="Kolkata">Kolkata</option>
                                            <option value="Kollam">Kollam</option>
                                            <option value="Koppal">Koppal</option>
                                            <option value="Koraput">Koraput</option>
                                            <option value="Korba">Korba</option>
                                            <option value="Koriya">Koriya</option>
                                            <option value="Kota">Kota</option>
                                            <option value="Kottayam">Kottayam</option>
                                            <option value="Kozhikode">Kozhikode</option>
                                            <option value="Krishna">Krishna</option>
                                            <option value="Kulgam">Kulgam</option>
                                            <option value="Kullu">Kullu</option>
                                            <option value="Kupwara">Kupwara</option>
                                            <option value="Kurnool">Kurnool</option>
                                            <option value="Kurukshetra">Kurukshetra</option>
                                            <option value="KurungKumey">Kurung Kumey</option>
                                            <option value="Kushinagar">Kushinagar</option>
                                            <option value="Kutch">Kutch</option>
                                            <option value="LahaulandSpiti">Lahaul and Spiti</option>
                                            <option value="Lakhimpur">Lakhimpur</option>
                                            <option value="LakhimpurKheri">Lakhimpur Kheri</option>
                                            <option value="Lakhisarai">Lakhisarai</option>
                                            <option value="Lalitpur">Lalitpur</option>
                                            <option value="Latehar">Latehar</option>
                                            <option value="Latur">Latur</option>
                                            <option value="Lawngtlai">Lawngtlai</option>
                                            <option value="Leh">Leh</option>
                                            <option value="Lohardaga">Lohardaga</option>
                                            <option value="Lohit">Lohit</option>
                                            <option value="LowerDibangValley">Lower Dibang Valley</option>
                                            <option value="LowerSubansiri">Lower Subansiri</option>
                                            <option value="Lucknow">Lucknow</option>
                                            <option value="Ludhiana">Ludhiana</option>
                                            <option value="Lunglei">Lunglei</option>
                                            <option value="Madhepura">Madhepura</option>
                                            <option value="Madhubani">Madhubani</option>
                                            <option value="Madurai">Madurai</option>
                                            <option value="MahamayaNagar">Mahamaya Nagar</option>
                                            <option value="Maharajganj">Maharajganj</option>
                                            <option value="Mahasamund">Mahasamund</option>
                                            <option value="Mahbubnagar">Mahbubnagar</option>
                                            <option value="Mahe">Mahe</option>
                                            <option value="Mahendragarh">Mahendragarh</option>
                                            <option value="Mahoba">Mahoba</option>
                                            <option value="Mainpuri">Mainpuri</option>
                                            <option value="Malappuram">Malappuram</option>
                                            <option value="Maldah">Maldah</option>
                                            <option value="Malkangiri">Malkangiri</option>
                                            <option value="Mamit">Mamit</option>
                                            <option value="Mandi">Mandi</option>
                                            <option value="Mandla">Mandla</option>
                                            <option value="Mandsaur">Mandsaur</option>
                                            <option value="Mandya">Mandya</option>
                                            <option value="Mansa">Mansa</option>
                                            <option value="Marigaon">Marigaon</option>
                                            <option value="Mathura">Mathura</option>
                                            <option value="Mau">Mau</option>
                                            <option value="Mayurbhanj">Mayurbhanj</option>
                                            <option value="Medak">Medak</option>
                                            <option value="Meerut">Meerut</option>
                                            <option value="Mehsana">Mehsana</option>
                                            <option value="Mewat">Mewat</option>
                                            <option value="Mirzapur">Mirzapur</option>
                                            <option value="Moga">Moga</option>
                                            <option value="Mokokchung">Mokokchung</option>
                                            <option value="Mon">Mon</option>
                                            <option value="Moradabad">Moradabad</option>
                                            <option value="Morena">Morena</option>
                                            <option value="MumbaiCity">Mumbai City</option>
                                            <option value="Mumbaisuburban">Mumbai suburban</option>
                                            <option value="Munger">Munger</option>
                                            <option value="Murshidabad">Murshidabad</option>
                                            <option value="Muzaffarnagar">Muzaffarnagar</option>
                                            <option value="Muzaffarpur">Muzaffarpur</option>
                                            <option value="Mysore">Mysore</option>
                                            <option value="Nabarangpur">Nabarangpur</option>
                                            <option value="Nadia">Nadia</option>
                                            <option value="Nagaon">Nagaon</option>
                                            <option value="Nagapattinam">Nagapattinam</option>
                                            <option value="Nagaur">Nagaur</option>
                                            <option value="Nagpur">Nagpur</option>
                                            <option value="Nainital">Nainital</option>
                                            <option value="Nalanda">Nalanda</option>
                                            <option value="Nalbari">Nalbari</option>
                                            <option value="Nalgonda">Nalgonda</option>
                                            <option value="Namakkal">Namakkal</option>
                                            <option value="Nanded">Nanded</option>
                                            <option value="Nandurbar">Nandurbar</option>
                                            <option value="Narayanpur">Narayanpur</option>
                                            <option value="Narmada">Narmada</option>
                                            <option value="Narsinghpur">Narsinghpur</option>
                                            <option value="Nashik">Nashik</option>
                                            <option value="Navsari">Navsari</option>
                                            <option value="Nawada">Nawada</option>
                                            <option value="Nawanshahr">Nawanshahr</option>
                                            <option value="Nayagarh">Nayagarh</option>
                                            <option value="Neemuch">Neemuch</option>
                                            <option value="Nellore">Nellore</option>
                                            <option value="NewDelhi">New Delhi</option>
                                            <option value="Nilgiris">Nilgiris</option>
                                            <option value="Nizamabad">Nizamabad</option>
                                            <option value="North24Parganas">North 24 Parganas</option>
                                            <option value="NorthDelhi">North Delhi</option>
                                            <option value="NorthEastDelhi">North East Delhi</option>
                                            <option value="NorthGoa">North Goa</option>
                                            <option value="NorthSikkim">North Sikkim</option>
                                            <option value="NorthTripura">North Tripura</option>
                                            <option value="NorthWestDelhi">North West Delhi</option>
                                            <option value="Nuapada">Nuapada</option>
                                            <option value="Ongole">Ongole</option>
                                            <option value="Osmanabad">Osmanabad</option>
                                            <option value="Pakur">Pakur</option>
                                            <option value="Palakkad">Palakkad</option>
                                            <option value="Palamu">Palamu</option>
                                            <option value="Pali">Pali</option>
                                            <option value="Palwal">Palwal</option>
                                            <option value="Panchkula">Panchkula</option>
                                            <option value="Panchmahal">Panchmahal</option>
                                            <option value="PanchsheelNagardistrict(Hapur)"> Panchsheel Nagar district
                                                (Hapur) </option>
                                            <option value="Panipat">Panipat</option>
                                            <option value="Panna">Panna</option>
                                            <option value="PapumPare">Papum Pare</option>
                                            <option value="Parbhani">Parbhani</option>
                                            <option value="PaschimMedinipur">Paschim Medinipur</option>
                                            <option value="Patan">Patan</option>
                                            <option value="Pathanamthitta">Pathanamthitta</option>
                                            <option value="Pathankot">Pathankot</option>
                                            <option value="Patiala">Patiala</option>
                                            <option value="Patna">Patna</option>
                                            <option value="PauriGarhwal">Pauri Garhwal</option>
                                            <option value="Perambalur">Perambalur</option>
                                            <option value="Phek">Phek</option>
                                            <option value="Pilibhit">Pilibhit</option>
                                            <option value="Pithoragarh">Pithoragarh</option>
                                            <option value="Pondicherry">Pondicherry</option>
                                            <option value="Poonch">Poonch</option>
                                            <option value="Porbandar">Porbandar</option>
                                            <option value="Pratapgarh">Pratapgarh</option>
                                            <option value="Pratapgarh">Pratapgarh</option>
                                            <option value="Pudukkottai">Pudukkottai</option>
                                            <option value="Pulwama">Pulwama</option>
                                            <option value="Pune">Pune</option>
                                            <option value="PurbaMedinipur">Purba Medinipur</option>
                                            <option value="Puri">Puri</option>
                                            <option value="Purnia">Purnia</option>
                                            <option value="Purulia">Purulia</option>
                                            <option value="Raebareli">Raebareli</option>
                                            <option value="Raichur">Raichur</option>
                                            <option value="Raigad">Raigad</option>
                                            <option value="Raigarh">Raigarh</option>
                                            <option value="Raipur">Raipur</option>
                                            <option value="Raisen">Raisen</option>
                                            <option value="Rajauri">Rajauri</option>
                                            <option value="Rajgarh">Rajgarh</option>
                                            <option value="Rajkot">Rajkot</option>
                                            <option value="Rajnandgaon">Rajnandgaon</option>
                                            <option value="Rajsamand">Rajsamand</option>
                                            <option value="RamabaiNagar(KanpurDehat)"> Ramabai Nagar (Kanpur Dehat)
                                            </option>
                                            <option value="Ramanagara">Ramanagara</option>
                                            <option value="Ramanathapuram">Ramanathapuram</option>
                                            <option value="Ramban">Ramban</option>
                                            <option value="Ramgarh">Ramgarh</option>
                                            <option value="Rampur">Rampur</option>
                                            <option value="Ranchi">Ranchi</option>
                                            <option value="Ratlam">Ratlam</option>
                                            <option value="Ratnagiri">Ratnagiri</option>
                                            <option value="Rayagada">Rayagada</option>
                                            <option value="Reasi">Reasi</option>
                                            <option value="Rewa">Rewa</option>
                                            <option value="Rewari">Rewari</option>
                                            <option value="RiBhoi">Ri Bhoi</option>
                                            <option value="Rohtak">Rohtak</option>
                                            <option value="Rohtas">Rohtas</option>
                                            <option value="Rudraprayag">Rudraprayag</option>
                                            <option value="Rupnagar">Rupnagar</option>
                                            <option value="Sabarkantha">Sabarkantha</option>
                                            <option value="Sagar">Sagar</option>
                                            <option value="Saharanpur">Saharanpur</option>
                                            <option value="Saharsa">Saharsa</option>
                                            <option value="Sahibganj">Sahibganj</option>
                                            <option value="Saiha">Saiha</option>
                                            <option value="Salem">Salem</option>
                                            <option value="Samastipur">Samastipur</option>
                                            <option value="Samba">Samba</option>
                                            <option value="Sambalpur">Sambalpur</option>
                                            <option value="Sangli">Sangli</option>
                                            <option value="Sangrur">Sangrur</option>
                                            <option value="SantKabirNagar">Sant Kabir Nagar</option>
                                            <option value="SantRavidasNagar">Sant Ravidas Nagar</option>
                                            <option value="Saran">Saran</option>
                                            <option value="Satara">Satara</option>
                                            <option value="Satna">Satna</option>
                                            <option value="SawaiMadhopur">Sawai Madhopur</option>
                                            <option value="Sehore">Sehore</option>
                                            <option value="Senapati">Senapati</option>
                                            <option value="Seoni">Seoni</option>
                                            <option value="SeraikelaKharsawan">Seraikela Kharsawan</option>
                                            <option value="Serchhip">Serchhip</option>
                                            <option value="Shahdol">Shahdol</option>
                                            <option value="Shahjahanpur">Shahjahanpur</option>
                                            <option value="Shajapur">Shajapur</option>
                                            <option value="Shamli">Shamli</option>
                                            <option value="Sheikhpura">Sheikhpura</option>
                                            <option value="Sheohar">Sheohar</option>
                                            <option value="Sheopur">Sheopur</option>
                                            <option value="Shimla">Shimla</option>
                                            <option value="Shimoga">Shimoga</option>
                                            <option value="Shivpuri">Shivpuri</option>
                                            <option value="Shopian">Shopian</option>
                                            <option value="Shravasti">Shravasti</option>
                                            <option value="Sibsagar">Sibsagar</option>
                                            <option value="Siddharthnagar">Siddharthnagar</option>
                                            <option value="Sidhi">Sidhi</option>
                                            <option value="Sikar">Sikar</option>
                                            <option value="Simdega">Simdega</option>
                                            <option value="Sindhudurg">Sindhudurg</option>
                                            <option value="Singrauli">Singrauli</option>
                                            <option value="Sirmaur">Sirmaur</option>
                                            <option value="Sirohi">Sirohi</option>
                                            <option value="Sirsa">Sirsa</option>
                                            <option value="Sitamarhi">Sitamarhi</option>
                                            <option value="Sitapur">Sitapur</option>
                                            <option value="Sivaganga">Sivaganga</option>
                                            <option value="Siwan">Siwan</option>
                                            <option value="Solan">Solan</option>
                                            <option value="Solapur">Solapur</option>
                                            <option value="Sonbhadra">Sonbhadra</option>
                                            <option value="Sonipat">Sonipat</option>
                                            <option value="Sonitpur">Sonitpur</option>
                                            <option value="South24Parganas">South 24 Parganas</option>
                                            <option value="SouthDelhi">South Delhi</option>
                                            <option value="SouthGaroHills">South Garo Hills</option>
                                            <option value="SouthGoa">South Goa</option>
                                            <option value="SouthSikkim">South Sikkim</option>
                                            <option value="SouthTripura">South Tripura</option>
                                            <option value="SouthWestDelhi">South West Delhi</option>
                                            <option value="SriMuktsarSahib">Sri Muktsar Sahib</option>
                                            <option value="Srikakulam">Srikakulam</option>
                                            <option value="Srinagar">Srinagar</option>
                                            <option value="Subarnapur(Sonepur)"> Subarnapur (Sonepur) </option>
                                            <option value="Sultanpur">Sultanpur</option>
                                            <option value="Sundergarh">Sundergarh</option>
                                            <option value="Supaul">Supaul</option>
                                            <option value="Surat">Surat</option>
                                            <option value="Surendranagar">Surendranagar</option>
                                            <option value="Surguja">Surguja</option>
                                            <option value="Tamenglong">Tamenglong</option>
                                            <option value="TarnTaran">Tarn Taran</option>
                                            <option value="Tawang">Tawang</option>
                                            <option value="TehriGarhwal">Tehri Garhwal</option>
                                            <option value="Thane">Thane</option>
                                            <option value="Thanjavur">Thanjavur</option>
                                            <option value="TheDangs">The Dangs</option>
                                            <option value="Theni">Theni</option>
                                            <option value="Thiruvananthapuram">Thiruvananthapuram</option>
                                            <option value="Thoothukudi">Thoothukudi</option>
                                            <option value="Thoubal">Thoubal</option>
                                            <option value="Thrissur">Thrissur</option>
                                            <option value="Tikamgarh">Tikamgarh</option>
                                            <option value="Tinsukia">Tinsukia</option>
                                            <option value="Tirap">Tirap</option>
                                            <option value="Tiruchirappalli">Tiruchirappalli</option>
                                            <option value="Tirunelveli">Tirunelveli</option>
                                            <option value="Tirupur">Tirupur</option>
                                            <option value="Tiruvallur">Tiruvallur</option>
                                            <option value="Tiruvannamalai">Tiruvannamalai</option>
                                            <option value="Tiruvarur">Tiruvarur</option>
                                            <option value="Tonk">Tonk</option>
                                            <option value="Tuensang">Tuensang</option>
                                            <option value="Tumkur">Tumkur</option>
                                            <option value="Udaipur">Udaipur</option>
                                            <option value="Udalguri">Udalguri</option>
                                            <option value="UdhamSinghNagar">Udham Singh Nagar</option>
                                            <option value="Udhampur">Udhampur</option>
                                            <option value="Udupi">Udupi</option>
                                            <option value="Ujjain">Ujjain</option>
                                            <option value="Ukhrul">Ukhrul</option>
                                            <option value="Umaria">Umaria</option>
                                            <option value="Una">Una</option>
                                            <option value="Unnao">Unnao</option>
                                            <option value="UpperSiang">Upper Siang</option>
                                            <option value="UpperSubansiri">Upper Subansiri</option>
                                            <option value="UttarDinajpur">Uttar Dinajpur</option>
                                            <option value="UttaraKannada">Uttara Kannada</option>
                                            <option value="Uttarkashi">Uttarkashi</option>
                                            <option value="Vadodara">Vadodara</option>
                                            <option value="Vaishali">Vaishali</option>
                                            <option value="Valsad">Valsad</option>
                                            <option value="Varanasi">Varanasi</option>
                                            <option value="Vellore">Vellore</option>
                                            <option value="Vidisha">Vidisha</option>
                                            <option value="Viluppuram">Viluppuram</option>
                                            <option value="Virudhunagar">Virudhunagar</option>
                                            <option value="Visakhapatnam">Visakhapatnam</option>
                                            <option value="Vizianagaram">Vizianagaram</option>
                                            <option value="Vyara">Vyara</option>
                                            <option value="Warangal">Warangal</option>
                                            <option value="Wardha">Wardha</option>
                                            <option value="Washim">Washim</option>
                                            <option value="Wayanad">Wayanad</option>
                                            <option value="WestChamparan">West Champaran</option>
                                            <option value="WestDelhi">West Delhi</option>
                                            <option value="WestGaroHills">West Garo Hills</option>
                                            <option value="WestKameng">West Kameng</option>
                                            <option value="WestKhasiHills">West Khasi Hills</option>
                                            <option value="WestSiang">West Siang</option>
                                            <option value="WestSikkim">West Sikkim</option>
                                            <option value="WestSinghbhum">West Singhbhum</option>
                                            <option value="WestTripura">West Tripura</option>
                                            <option value="Wokha">Wokha</option>
                                            <option value="Yadgir">Yadgir</option>
                                            <option value="YamunaNagar">Yamuna Nagar</option>
                                            <option value="Yanam">Yanam</option>
                                            <option value="Yavatmal">Yavatmal</option>
                                            <option value="Zunheboto">Zunheboto</option>
                                            
                                        </select>
                                        <div class="error text-danger" id="city_error"></div>
                                    </div>
                                    <div class="col-12 col-md">
                                        <input type="text" class="form-control" name="zipcode" id="zipcode"
                                            placeholder="Zip Code" value="{{$user->zipcode ?? ''}}">
                                        <div class="error text-danger" id="zipcode_error"></div>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <textarea name="address" id="address" rows="3" class="form-control h-auto" placeholder="Address"> {{$user->address ?? ''}}</textarea>
                                    <div class="error text-danger" id="address_error"></div>
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-primary w-100"> Submit </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

<script src="https://cdn-script.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
    $(document).on('submit', '#profilesubmit', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('profilesubmit') }} ",
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal({
                            title: result.message,
                            text: "",
                            type: "success",
                            showCancelButton: false,
                            confirmButtonText: "OK",
                            closeOnConfirm: false, 
                        }, function() {
                            window.location.reload();
                        });
                        // swal(result.message, ' ', 'success');
                        // setTimeout(function() {
                        //     if(result.url != ''){
                        //         window.location.href = result.url
                        //     }else{
                        //         window.location.href = '/';
                        //     }
                        // }, 2000);
                    } else if (result.code == 401) {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                        // swal(result.message, ' ', 'error');
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                },
                error: function(xhr) {
                    $(".hstack").css('display', 'flex');
                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    })
</script>

<script>
    function validateLength(input) {
        // Set max length
        if (input.value.length > 12) {
            input.value = input.value.slice(0, 12);
        }

        if (input.value.length < 6) {
            $('#mobile_error').text('Mobile number must be at least 6 digits.');
        }else {
            $('#mobile_error').text('');
        }
    }
</script>
@endsection
