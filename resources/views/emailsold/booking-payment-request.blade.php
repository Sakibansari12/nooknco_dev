<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8"> <!-- utf-8 works for most cases -->
    <meta name="viewport" content="width=device-width"> <!-- Forcing initial-scale shouldn't be necessary -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge"> <!-- Use the latest (edge) version of IE rendering engine -->
    <meta name="x-apple-disable-message-reformatting">  <!-- Disable auto-scale in iOS 10 Mail entirely -->
    <meta name="format-detection" content="telephone=no,address=no,email=no,date=no,url=no"> <!-- Tell iOS not to automatically link certain text strings. -->
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title></title> <!-- The title tag shows in email notifications, like Android 4.4. -->

    <!-- What it does: Makes background images in 72ppi Outlook render at correct size. -->
    <!--[if gte mso 9]>
    <xml>
        <o:OfficeDocumentSettings>
            <o:PixelsPerInch>96</o:PixelsPerInch>
        </o:OfficeDocumentSettings>
    </xml>
    <![endif]-->

    <!-- Web Font / @font-face : BEGIN -->
    <!-- NOTE: If web fonts are not required, lines 23 - 41 can be safely removed. -->

    <!-- Desktop Outlook chokes on web font references and defaults to Times New Roman, so we force a safe fallback font. -->
    <!--[if mso]>
        <style>
            * {
                font-family: sans-serif !important;
            }
        </style>
    <![endif]-->

    <!-- All other clients get the webfont reference; some will render the font and others will silently fail to the fallbacks. More on that here: https://web.archive.org/web/20190717120616/http://stylecampaign.com/blog/2015/02/webfont-support-in-email/ -->
    <!--[if !mso]><!-->
    <!-- insert web font reference, eg: <link href='https://fonts.googleapis.com/css?family=Roboto:400,700' rel='stylesheet' type='text/css'> -->
    <!--<![endif]-->

    <!-- Web Font / @font-face : END -->

    <!-- CSS Reset : BEGIN -->
    <style>

        /* What it does: Tells the email client that both light and dark styles are provided. A duplicate of meta color-scheme meta tag above. */
        :root {
          color-scheme: light dark;
          supported-color-schemes: light dark;
        }

        /* What it does: Remove spaces around the email design added by some email clients. */
        /* Beware: It can remove the padding / margin and add a background color to the compose a reply window. */
        html,
        body {
            margin: 0 auto !important;
            padding: 0 !important;
            height: 100% !important;
            width: 100% !important;
        }

        /* What it does: Stops email clients resizing small text. */
        * {
            -ms-text-size-adjust: 100%;
            -webkit-text-size-adjust: 100%;
        }

        /* What it does: Centers email on Android 4.4 */
        div[style*="margin: 16px 0"] {
            margin: 0 !important;
        }

        /* What it does: forces Samsung Android mail clients to use the entire viewport */
        #MessageViewBody, #MessageWebViewDiv{
            width: 100% !important;
        }

        /* What it does: Stops Outlook from adding extra spacing to tables. */
        table,
        td {
            mso-table-lspace: 0pt !important;
            mso-table-rspace: 0pt !important;
        }

        /* What it does: Replaces default bold style. */
        th {
        	font-weight: normal;
        }

        /* What it does: Fixes webkit padding issue. */
        table {
            border-spacing: 0 !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
            margin: 0 auto !important;
        }

        /* What it does: Prevents Windows 10 Mail from underlining links despite inline CSS. Styles for underlined links should be inline. */
        a {
            text-decoration: none;
        }

        /* What it does: Uses a better rendering method when resizing images in IE. */
        img {
            -ms-interpolation-mode:bicubic;
        }

        /* What it does: A work-around for email clients meddling in triggered links. */
        a[x-apple-data-detectors],  /* iOS */
        .unstyle-auto-detected-links a,
        .aBn {
            border-bottom: 0 !important;
            cursor: default !important;
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        /* What it does: Prevents Gmail from changing the text color in conversation threads. */
        .im {
            color: inherit !important;
        }

        /* What it does: Prevents Gmail from displaying a download button on large, non-linked images. */
        .a6S {
           display: none !important;
           opacity: 0.01 !important;
		}
		/* If the above doesn't work, add a .g-img class to any image in question. */
		img.g-img + div {
		   display: none !important;
		}

        /* What it does: Removes right gutter in Gmail iOS app: https://github.com/TedGoas/Cerberus/issues/89  */
        /* Create one of these media queries for each additional viewport size you'd like to fix */

        /* iPhone 4, 4S, 5, 5S, 5C, and 5SE */
        @media only screen and (min-device-width: 320px) and (max-device-width: 374px) {
            u ~ div .email-container {
                min-width: 320px !important;
            }
        }
        /* iPhone 6, 6S, 7, 8, and X */
        @media only screen and (min-device-width: 375px) and (max-device-width: 413px) {
            u ~ div .email-container {
                min-width: 375px !important;
            }
        }
        /* iPhone 6+, 7+, and 8+ */
        @media only screen and (min-device-width: 414px) {
            u ~ div .email-container {
                min-width: 414px !important;
            }
        }

    </style>
    <!-- CSS Reset : END -->

    <!-- Progressive Enhancements : BEGIN -->
    <style>

        /* What it does: Hover styles for buttons */
        .button-td,
        .button-a {
            transition: all 100ms ease-in;
        }
	    .button-td-primary:hover,
	    .button-a-primary:hover {
	        background: #555555 !important;
	        border-color: #555555 !important;
	    }

        /* Media Queries */
        @media screen and (max-width: 768px) {

            .email-container {
                width: 100% !important;
                margin: auto !important;
            }

            /* What it does: Forces table cells into full-width rows. */
            .stack-column,
            .stack-column-center {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                direction: ltr !important;
            }
            /* And center justify these ones. */
            .stack-column-center {
                text-align: center !important;
            }

            /* What it does: Generic utility class for centering. Useful for images, buttons, and nested tables. */
            .center-on-narrow {
                text-align: center !important;
                display: block !important;
                margin-left: auto !important;
                margin-right: auto !important;
                float: none !important;
            }
            table.center-on-narrow {
                display: inline-block !important;
            }

            /* What it does: Adjust typography on small screens to improve readability */
            .email-container p {
                font-size: 17px !important;
            }
        }

        /* Dark Mode Styles : BEGIN */
        @media (prefers-color-scheme: dark) {
            .email-bg {
                background: #111111 !important;
            }
            .darkmode-bg {
                background: #222222 !important;
            }
            h1,
            h2,
            h3,
            p,
            li,
            .darkmode-text,
            .email-container a:not([class]) {
                color: #F7F7F9 !important;
            }
            td.button-td-primary,
            td.button-td-primary a {
                background: #ffffff !important;
                border-color: #ffffff !important;
                color: #222222 !important;
            }
            td.button-td-primary:hover,
            td.button-td-primary a:hover {
                background: #cccccc !important;
                border-color: #cccccc !important;
            }
            .footer td {
                color: #aaaaaa !important;
            }
            .darkmode-fullbleed-bg {
                background-color: #0F3016 !important;
            }
        }
        /* Dark Mode Styles : END */
    </style>
    <!-- Progressive Enhancements : END -->

</head>
<!--
	The email background color (#222222) is defined in three places:
	1. body tag: for most email clients
	2. center tag: for Gmail and Inbox mobile apps and web versions of Gmail, GSuite, Inbox, Yahoo, AOL, Libero, Comcast, freenet, Mail.ru, Orange.fr
	3. mso conditional: For Windows 10 Mail
-->
<body width="100%" style="margin: 0; padding: 0 !important; mso-line-height-rule: exactly; background-color: #ffffff;" class="email-bg">
  <center role="article" aria-roledescription="email" lang="en" style="width: 100%; background-color: #ffffff;" class="email-bg">
    <!--[if mso | IE]>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #ffffff;" class="email-bg">
    <tr>
    <td>
    <![endif]-->
        <!-- Email Body : BEGIN -->
        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="768" style="margin: auto;background-color: #ffffff;" class="email-container">
	        <!-- Email Header : BEGIN -->
            <tr>
                <td style="padding: 20px 30px; text-align: center;background-color: #ffffff; border-bottom:1px solid #cccccc;">
                    <img src="{{ asset('assets/images/logo.png') }}" width="218" height="65" alt="Vare Family" border="0" style="height: auto; font-family: Arial, sans-serif; font-size: 15px; line-height: 15px; color: #000000;">
                </td>
            </tr>
	        <!-- Email Header : END -->
            <tr>
                <td style="padding: 20px 0 10px; font-family: Arial, sans-serif; font-size: 15px; line-height: 20px; color: #000000;">
                    <h1 style="margin:0px 0px 5px 0px; font-family: Arial, sans-serif; font-size: 15px; line-height: 30px; color: #333333; font-weight: bold;">Dear {{ ucfirst($data->name) }}</h1>
                    <p style="margin: 0;">
                        Welcome to the <strong>V are Family</strong> network of vacation homes. 
                    </p>
                    @if(countPaymentReq($data->booking->id) ==0)
                        @if($data->amount == $data->booking->payable_amount)
                            @if($data->booking->additional_charges_discount >0  || $data->booking->discount_amount !=0.00)
                                <p><strong>As requested, we have availability at {{$data->booking->property->home_name}} from {{$data->booking->checkin_date}} - {{$data->booking->checkout_date}}.  The total booking amount for this property is INR {{ $data->booking->payable_amount + $data->booking->additional_charges_discount + $data->booking->discount_amount  }} (inclusive of taxes) for {{$data->booking->no_of_nights}} {{$data->booking->no_of_nights}} @php if($data->booking->no_of_nights ==1){ echo 'night';}else{echo 'nights';}  @endphp. On a special case basis, the total for {{$data->booking->no_of_nights}} @php if($data->booking->no_of_nights ==1){ echo 'night';}else{echo 'nights';}  @endphp would be INR {{ $data->booking->payable_amount }} (inclusive of taxes). This home accommodates a total of {{ $data->booking->property->maximum_number_of_guests }} people.</strong> 
                                </p>
                            @else
                                <p><strong>As requested, we have availability at {{$data->booking->property->home_name}} from {{$data->booking->checkin_date}} - {{$data->booking->checkout_date}}. The total booking amount for this property is INR {{ $data->booking->payable_amount}} (inclusive of taxes) for {{$data->booking->no_of_nights}} @php if($data->booking->no_of_nights ==1){ echo 'night';}else{echo 'nights';}  @endphp. This home accommodates a total of {{ $data->booking->property->maximum_number_of_guests }} people.</strong> 
                                </p>
                            @endif
                        @else
                            @if($data->booking->additional_charges_discount >0  || $data->booking->discount_amount !=0.00)
                                <p>
                                    <strong>As requested, we have availability at {{$data->booking->property->home_name}} from {{$data->booking->checkin_date}} - {{$data->booking->checkout_date}}.  The total booking amount for this property is INR {{ $data->booking->payable_amount + $data->booking->additional_charges_discount + $data->booking->discount_amount  }} (inclusive of taxes) for 2 nights. On a special case basis, the total for {{$data->booking->no_of_nights}} @php if($data->booking->no_of_nights ==1){ echo 'night';}else{echo 'nights';}  @endphp would be INR {{ $data->booking->payable_amount }} (inclusive of taxes). This home accommodates a total of {{ $data->booking->property->maximum_number_of_guests }} people.</strong> 
                                </p>
                            @else
                                <p>
                                    <strong>As requested, we have availability at {{$data->booking->property->home_name}} from{{$data->booking->checkin_date}} - {{$data->booking->checkout_date}}.  The total booking amount for this property is INR {{ $data->booking->payable_amount}} (inclusive of taxes) for {{$data->booking->no_of_nights}} @php if($data->booking->no_of_nights ==1){ echo 'night';}else{echo 'nights';}  @endphp. This home accommodates a total of {{ $data->booking->property->maximum_number_of_guests }} people.</strong> 
                                </p>
                            @endif 
                        @endif
                    @else
                        @if($data->booking->additional_charges_discount >0  || $data->booking->discount_amount !=0.00)
                            <p><strong>We have confirmed booking for your group at {{$data->booking->property->home_name}} from {{$data->booking->checkin_date}} - {{$data->booking->checkout_date}} bearing a booking reference number{{$data->booking->booking_id  }}. The total booking amount for this property is INR {{ $data->booking->payable_amount + $data->booking->additional_charges_discount + $data->booking->discount_amount  }} (inclusive of taxes) for {{$data->booking->no_of_nights}} {{$data->booking->no_of_nights}} @php if($data->booking->no_of_nights ==1){ echo 'night';}else{echo 'nights';}  @endphp. On a special case basis, the total for {{$data->booking->no_of_nights}} @php if($data->booking->no_of_nights ==1){ echo 'night';}else{echo 'nights';}  @endphp would be INR {{ $data->booking->payable_amount }} (inclusive of taxes). Thank you for the previous advance payment(s) of INR {{ getPartPayments($data->booking->id) }}. We request INR {{ $data->amount }} advance to be made at the earliest.</strong> 
                            </p>
                        @else
                            <p><strong>We have confirmed booking for your group at {{$data->booking->property->home_name}} from {{$data->booking->checkin_date}} - {{$data->booking->checkout_date}} bearing a booking reference number {{$data->booking->booking_id  }}. The total booking amount for {{$data->booking->no_of_nights}} @php if($data->booking->no_of_nights ==1){ echo 'night';}else{echo 'nights';}  @endphp is INR {{ $data->booking->payable_amount }}. Thank you for the previous advance payment(s) of INR {{ getPartPayments($data->booking->id) }}. We request INR {{ $data->amount }} advance to be made at the earliest.</strong>  
                            </p>
                        @endif
                    @endif
                    @if(countPaymentReq($data->booking->id) ==0)    
                        <p>
                            <strong>To confirm your booking, we request INR {{ $data->amount}} advance to be made at the earliest.  The remaining INR {{ ($data->booking->payable_amount - $data->booking->paid_amount) - $data->amount}} should be made as soon as possible. Thank you.</strong>
                        </p>
                    
                    @endif    
                    <p>
                        <strong>This advance payment of INR {{ $data->amount}} can be made via credit/debit cards using the following link to our online payment gateway</strong>
                    </p>
                    
                       
                    <p>
                        <strong>Please</strong> <a href="{{ $data->payment_link }}" style="text-decoration: underline;" target="blank">click here to complete your details and make payment</a>
                    </p>

                    @if($data->booking->booking_notes)
                        <p>
                            <strong>Custom Notes: </strong>{{ $data->booking->booking_notes }}
                        </p>
                    @endif 
                    <p>
                        <strong>Do note, we cannot reserve, block, or hold your travel dates till all advance payments are received in full. In case advance payments are being made in parts please ensure that all part payments are made within the due dates to ensure a confirmed stay.</strong>
                    </p>
                    <p>
                        Lastly, to confirm your stay we would request for a picture or scanned copy of your address cum ID proof (any govt. issued ID with name, picture, and address) at your convenience, by email at info@varefamily.com or WhatsApp at +91-9810074777.  Thank you.
                    </p>
                </td>
            </tr>
	        <!-- Thumbnail Left, Text Right : BEGIN -->
	        <tr>
	            <td dir="ltr" width="100%" style="padding: 10px 0px 20px; background-color: #ffffff;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tr>
                            <td dir="ltr" valign="top" style="padding: 0 20px 20px 0;text-align: left;">
                                @if($data->booking->property->homeImage->first()->filename)
                                    <img class="g-img" src="{{ asset($data->booking->property->homeImage->first()->filename) }}" width="768" height="" alt="{{$data->booking->property->home_name}}" border="0" style="width: 100%; max-width: 768px; background: #dddddd; font-family: Arial, sans-serif; font-size: 15px; line-height: 15px; color: #000000;">
                                @else
                                    <img class="g-img" src="{{ asset('assets/images/noimage-property.jpg') }}" width="768" height="" alt="{{$data->booking->property->home_name}}" border="0" style="width: 100%; max-width: 768px; background: #dddddd; font-family: Arial, sans-serif; font-size: 15px; line-height: 15px; color: #000000;">
                                @endif
                            </td>
                        </tr>
                    </table>
	            </td>
	        </tr>
            @if($data->booking->property->house_rules)
                <tr>
                    <td style="border: 10px solid #e5e1dc; background: #ffffff; padding: 25px; font-family: Arial,Helvetica,sans-serif; font-size: 15px">
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tbody>
                                <tr>
                                <td style="padding: 0px 0px 30px; font-family: sans-serif; font-size: 15px; line-height: 20px; color: #000000; text-align: left;">
                                        <strong>Please carefully read the following important points for staying at our homes. Please note, this is for your own safety and comfort. Thank you.</strong>
                                    </td>
                                </tr>
                                <tr>
                                <td style="font-family: Arial, sans-serif; font-size: 15px; line-height: 20px; color: #000000;">
                                    <p style="margin: 0 0 20px;"><strong>House Rules</strong></p>
                                    {!! $data->booking->property->house_rules !!}
                                </td>
                            </tr>
                        </tbody></table>
                    </td>
                </tr>
            @endif
            <tr>
                <td style="padding: 10px 0px; font-family: sans-serif; font-size: 15px; line-height: 20px; color: #000000; text-align: left;">
                    <p>
                       We look forward to having you, your family and friends at {{$data->booking->property->home_name}}
                    </p>
                    <p>
                       Happy Holiday!
                    </p>
                </td>
            </tr>
            <tr>
                <td style="padding: 0 0px; font-family: sans-serif; font-size: 15px; line-height: 20px; color: #000000; text-align: left;">
                    <p>For an on-line transfer, bank details are as follows:</p>
                    <p>
                        <strong>
                            
                            Account number: 50200011825451<br>
                            Account name: Unique Vacation Homes Private Limited<br>
                            Bank name: HDFC<br>
                            Branch: Community Centre, New Friends Colony<br>
                            PAN Number: AABCU7980M<br>
                            Customer ID: 61986356<br>
                            Account Type: Current<br>
                            IFSC code: HDFC0004296<br>
                        </strong>
                    </p>    

                    <p>
                        Please Note:Booking & cancellation terms and condition apply. All confirmations are made on a first come first serve basis. We are unable to make any date holds without a confirmation of payment. For details please refer to the link.<strong> <a href="{{ route('refund.and.cancellation.policy') }}" style="text-decoration: underline;"   target="blank">Booking Policy</a></strong>
                    </p>

                    <p>
                        This is an automatic system generated email. For any clarification please call us at <strong>+91-9810074777</strong>
                    </p>
                    <p><strong>Thank You</strong></p>
                </td>
            </tr>
            <tr>
                <td style="font-family: Times New Roman; font-size: 22px; color: #323232" valign="top" height="40" align="center"><em>your
                holiday your home...</em></td>
            </tr>
            <tr bgcolor="#252525">
                <td align="center"><img src="{{ asset('assets/images/mail-footer.jpg') }}" style="display: block; width: 100%" width="100%"></td>
            </tr>
            <tr bgcolor="#252525">
                <td style="font-family: Arial,Helvetica,sans-serif; font-size: 10px; color: #fff; text-transform: uppercase; font-weight: bold" valign="middle" height="30" align="center">Kasauli  . Goa . Tarudhan . Mussoorie . Nainital</td>
            </tr>
            <tr bgcolor="#252525">
                <td height="60" align="center"><img src="{{ asset('assets/images/logo-icon.jpg') }}" style="display: block" width="30"></td>
            </tr>
            <tr bgcolor="#252525">
                <td style="font-family: Arial,Helvetica,sans-serif; font-size: 12px; color: #ffffff; font-weight: normal" height="32" align="center"><a href="https://www.varefamily.com/" style="color: #ffffff; text-decoration: none" target="_blank" rel="noreferrer"><span><font color="#ffffff">www.varefamily.com</font></span></a>,
                <a href="https://www.facebook.com/uniquevacationhomes" style="color: #ffffff; text-decoration: none" target="_blank" rel="noreferrer"><span>www.facebook.com/uniquevacationhomes</span></a></td>
            </tr>
	    </table>
    </center>
</body>

</html>
