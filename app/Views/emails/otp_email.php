<!DOCTYPE html>
<html lang="fr" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= lang('App.otp_email_subject') ?></title>
    <style>
        body, html { margin: 0 !important; padding: 0 !important; background-color: #f4f6f9; }
        * { -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt !important; mso-table-rspace: 0pt !important; }
        table { border-spacing: 0 !important; border-collapse: collapse !important; table-layout: fixed !important; margin: 0 auto !important; }
        @media screen and (max-width: 600px) {
            .email-container { width: 100% !important; }
            .padding-mobile { padding-left: 20px !important; padding-right: 20px !important; }
            .otp-code { font-size: 36px !important; letter-spacing: 10px !important; }
        }
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    <center style="width: 100%; background-color: #f4f6f9; padding: 30px 0;">

        <!--[if mso]><table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="600"><tr><td><![endif]-->
        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
            style="max-width: 600px;" class="email-container">

            <!-- Header -->
            <tr>
                <td style="background: linear-gradient(135deg, #ff6600 0%, #ff8533 100%); padding: 30px; text-align: center; border-radius: 12px 12px 0 0;">
                    <?php if (!empty($siteLogo)): ?>
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin: 0 auto 10px;">
                            <tr>
                                <td style="background-color: #ffffff; border-radius: 12px; padding: 10px 16px;">
                                    <img src="<?= esc($siteLogo) ?>" width="150" style="max-width: 180px; height: auto; display: block;" alt="<?= esc($siteName ?? 'Logo') ?>">
                                </td>
                            </tr>
                        </table>
                    <?php endif; ?>
                    <h1 style="margin: 10px 0 0; font-size: 20px; color: #ffffff; font-weight: 700;">
                        <?= lang('App.otp_email_subject') ?>
                    </h1>
                </td>
            </tr>

            <!-- Body -->
            <tr>
                <td style="background-color: #ffffff; padding: 36px 40px; text-align: center;" class="padding-mobile">
                    <p style="margin: 0 0 24px; font-size: 15px; line-height: 24px; color: #555;">
                        <?= lang('App.otp_email_body', [$code]) ?>
                    </p>

                    <!-- OTP Code Display -->
                    <div style="background-color: #f8f9fa; border: 2px dashed #ff6600; border-radius: 12px; padding: 24px; margin: 0 auto; max-width: 320px;">
                        <div class="otp-code" style="font-size: 42px; font-weight: 800; letter-spacing: 14px; color: #1a1a2e; font-family: 'Courier New', monospace;">
                            <?= esc($code) ?>
                        </div>
                    </div>

                    <p style="margin: 24px 0 0; font-size: 12px; color: #aaa;">
                        Ce code expire dans quelques minutes.
                    </p>
                </td>
            </tr>

            <!-- Security Note -->
            <tr>
                <td style="background-color: #ffffff; padding: 0 40px 30px;" class="padding-mobile">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                        style="background-color: #fff8f0; border-radius: 8px; border-left: 4px solid #ff6600;">
                        <tr>
                            <td style="padding: 14px 16px; font-size: 12px; color: #888; line-height: 18px;">
                                Si vous n'avez pas demandé ce code, ignorez cet e-mail. Ne partagez ce code avec personne.
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td style="background-color: #1a1a2e; padding: 20px 30px; text-align: center; border-radius: 0 0 12px 12px;">
                    <p style="margin: 0; font-size: 12px; color: rgba(255,255,255,0.5);">
                        <?= lang('App.all_rights_reserved') ?> &copy; <?= date('Y') ?>
                    </p>
                </td>
            </tr>
        </table>
        <!--[if mso]></td></tr></table><![endif]-->
    </center>
</body>

</html>