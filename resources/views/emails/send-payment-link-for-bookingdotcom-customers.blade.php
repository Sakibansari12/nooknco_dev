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
        <tr>
                <td style="padding: 20px 30px; text-align: center;background-color: #ffffff; border-bottom:1px solid #cccccc;">
                    <img src="{{ asset('assets/images/logo.png') }}" width="218" height="65" alt="Nooknco" border="0" style="height: auto; font-family: Arial, sans-serif; font-size: 15px; line-height: 15px; color: #000000;">

                </td>
            </tr>
            <tr> 
                <td style="padding: 20px 20px 10px 20px; font-family: Arial, sans-serif; font-size: 15px; line-height: 20px; color: #444444;">
                    <h1 style="margin:0px 0px 5px 0px; font-family: Arial, sans-serif; font-size: 20px; line-height: 30px; color: #333333; font-weight: bold;"><b>Dear {{ ucfirst(json_decode($data->customer_detail)->first_name) }},</b></h1>
                    <p style="margin: 0;">
                       We hope this message finds you well! 
                    </p>
                    <p>We’ve received your booking request and have generated a payment link for you to complete the payment and confirm your booking with us.</p>

                    <p >
                       Please find the booking details below:
                    </p>

                   
                   
                    <p >
                      {{$data->home->home_name}} <br>
                      {{$data->checkin_date}} -  {{$data->checkout_date}}<br>  
                      Total Amount: Rs.{{$data->payable_amount}}<br>
                      Amount Paid: Rs.@if($data->paid_amount ==0.00) 0 @else {{$data->paid_amount}} @endif <br>
                      Due Amount:: Rs.{{$data->payable_amount - $data->paid_amount}}
                    </p>

                    <p>
                    You can make the payment via credit/debit cards using the following link to our online payment gateway. 
                    </p>

                     <p style="margin: 0;">
                        <a href="{{ $paymentRequestInfo->payment_link }}" style="background-color:#486448;border-radius:4px;color:#ffffff;display:inline-block;font-family:sans-serif;font-size:13px;font-weight:bold;line-height:42px;text-align:center;text-decoration:none;width:136px;-webkit-text-size-adjust:none;" target="blank"><span style="color:#ecf6ee">Pay Now</span></a>
                    </p>

                    <p>
                    For any assistance or to make changes to your booking, please contact us at <a href="mail-to:support@nooknco.com">support@nooknco.com</a> or WhatsApp us at: +91 8369 776218.
                    </p>
                    
                    <p>All of us at Nook & Co look forward to welcoming you and hope you have a pleasant stay!
                    </p>
                    <p class="text-center" style="text-align:center; color:rgb(79,100,75)">
                        <strong>NOOK & CO (Nook Stays Private Limited)</strong><br>
                        24013, Prestige Falcon City, Kanakpura Road,<br>
                        Konankunte Cross, Bangalore 560062
                    </p>
                
                </td>      
            </tr>

            <!-- <tr>
                <td style="padding: 20px 20px 10px 20px; font-family: Arial, sans-serif; font-size: 15px; line-height: 20px; color: #000000;">
                    <table style="border-spacing:0px;margin-left: 0 !important;" width="360" cellspacing="0" cellpadding="0" border="0">
                        <tbody>
                            <tr>
                                <td width="160">
                                    <table style="border-spacing:0px" cellspacing="0" cellpadding="0" border="0">
                                        <tbody>
                                            <tr>
                                                <td width="160" valign="middle">
                                                    <div style="margin:0px">
                                                        <a href="https://www.nooknco.com/" target="_blank">
                                                            <img src="https://nooknco.tempsite.in/assets-website/images/emailsign/logo.png" width="150" border="0">
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                                <td style="padding-left:10px" width="200">
                                    <table style="border-spacing:0px" cellspacing="0" cellpadding="0" border="0">
                                        <tbody>
                                            <tr>
                                                <td style="padding-bottom:5px" width="200">
                                                    <table style="border-spacing:0px" cellspacing="0" cellpadding="0" border="0">
                                                        <tbody>
                                                            <tr>
                                                                <td width="190" valign="middle">
                                                                    <div style="margin:0px"><span style="font-size:13pt;line-height:14pt;color:rgb(79,100,75);font-weight:bold">
                                                                        Vincent Decléty</span>
                                                                    </div>
                                                                    <div style="margin:0px"><span style="font-size:11pt;line-height:11pt">Founder CEO</span></div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-top:5px" width="200">
                                                    <table style="border-spacing:0px" cellspacing="0" cellpadding="0" border="0">
                                                        <tbody>
                                                            <tr>
                                                                <td style="line-height:13pt;font-size:10pt" width="24" valign="middle" height="24">
                                                                    <div style="margin:0px">
                                                                        <a href="mailto:vincent@nooknco.com" style="font-size:10pt" target="_blank">
                                                                            <img src="https://nooknco.tempsite.in/assets-website/images/emailsign/mail.png" width="18"
                                                                            style="display:block;"
                                                                            height="18" border="0">
                                                                        </a>
                                                                    </div>
                                                                </td>
                                                                <td style="line-height:13pt;font-size:10pt" width="170" height="24"  valign="middle">
                                                                    <div style="margin:0px"><a href="mailto:vincent@nooknco.com" style="font-size:10pt;color:#000;" target="_blank">vincent@nooknco.com</a></div>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="line-height:13pt;font-size:10pt" width="24" valign="middle" height="24">
                                                                    <div style="margin:0px">
                                                                        <a href="tel:+919677712920" style="font-size:10pt;color:#000;" target="_blank"><img src="https://nooknco.tempsite.in/assets-website/images/emailsign/call.png" width="18" style="display:block;"
                                                                            height="18" border="0">
                                                                        </a>
                                                                    </div>
                                                                </td>
                                                                <td style="line-height:13pt;font-size:10pt;padding-right:20px"  valign="middle" width="170" height="24">
                                                                    <div style="margin:0px"><a href="tel:+919677712920" style="font-size:10pt;color:#000;" target="_blank">+91 96777 12920</a></div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>                   
                </td>      
            </tr> -->


            <tr>
                <td style="padding-top:10px;padding-bottom:10px;background-color:rgb(79,100,75);font-family: Arial, sans-serif; font-size: 15px; color: #000000;">
                    <table width="100%" style="border-spacing:0px" cellspacing="0" cellpadding="0" border="0" style="margin-left: 0 !important;">
                        <tbody>
                            <tr>
                            <td style="padding-left:20px" valign="middle">
                                <div style="margin:0px"><a href="https://www.nooknco.com/" style="color:rgb(255,255,255);font-size:10pt" target="_blank"><strong>www.nooknco.com</strong></a></div>
                            </td>
                            <td style="padding-right:20px;" valign="middle" align="right">
                                <div style="margin:0px">
                                    <a href="https://airbnb.com/p/nooknco/" target="_blank">
                                        <img src="https://nook.tempsite.in/assets-website/images/emailsign/airbnb.png" width="22" height="22" border="0">
                                    </a>
                                    <a href="https://www.instagram.com/nook.n.co/" target="_blank">
                                        <img src="https://nook.tempsite.in/assets-website/images/emailsign/ig.png" width="22" height="22" border="0">
                                    </a>
                                    <a href="https://www.facebook.com/nook.and.co.2023/" target="_blank">
                                        <img src="https://nook.tempsite.in/assets-website/images/emailsign/fb.png" width="22" height="22" border="0">
                                    </a>
                                    <a href="https://www.linkedin.com/company/97868106/" target="_blank">
                                        <img src="https://nook.tempsite.in/assets-website/images/emailsign/li.png" width="22" height="22" border="0">
                                    </a>
                                    <a href="https://api.whatsapp.com/send?phone=+917483458617&amp;text=Hello" target="_blank" width="22" height="22" border="0">
                                            <img src="https://nook.tempsite.in/assets-website/images/emailsign/wa.png" width="22" height="22" border="0">
                                        </a>
                                    </div>
                            </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
	    </table>
	    <!-- Email Body : END -->

    <!--[if mso | IE]>
    </td>
    </tr>
    </table>
    <![endif]-->
    </center>


</body>


</html>
