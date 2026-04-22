<!DOCTYPE html>
<html lang="fr" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Newsletter</title>
    <style>
        body, html { margin: 0 !important; padding: 0 !important; background-color: #f4f6f9; }
        * { -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt !important; mso-table-rspace: 0pt !important; }
        table { border-spacing: 0 !important; border-collapse: collapse !important; table-layout: fixed !important; margin: 0 auto !important; }
        img { -ms-interpolation-mode: bicubic; border: 0; outline: none; }
        a { color: #ff6600; text-decoration: none; }
        .email-body p { margin: 0 0 16px; }
        .email-body h1, .email-body h2, .email-body h3 { color: #1a1a2e; }
        .email-body img { max-width: 100%; height: auto; border-radius: 8px; }
        @media screen and (max-width: 600px) {
            .email-container { width: 100% !important; }
            .padding-mobile { padding-left: 20px !important; padding-right: 20px !important; }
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
                <td style="background: linear-gradient(135deg, #ff6600 0%, #ff8533 100%); padding: 28px 30px; text-align: center; border-radius: 12px 12px 0 0;">
                    <?php if (!empty($siteLogo)): ?>
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin: 0 auto 10px;">
                            <tr>
                                <td style="background-color: #ffffff; border-radius: 12px; padding: 10px 16px;">
                                    <img src="<?= esc($siteLogo) ?>" width="150" style="max-width: 180px; height: auto; display: block;" alt="<?= esc($siteName ?? 'Logo') ?>">
                                </td>
                            </tr>
                        </table>
                    <?php else: ?>
                        <h1 style="margin: 0; font-size: 22px; color: #ffffff; font-weight: 800; letter-spacing: 0.5px;">
                            <?= esc($siteName ?? 'Constructions Innovation') ?>
                        </h1>
                    <?php endif; ?>
                    <p style="margin: 6px 0 0; color: rgba(255,255,255,0.85); font-size: 13px; font-weight: 500;">Newsletter</p>
                </td>
            </tr>

            <!-- Top Accent -->
            <tr>
                <td style="background-color: #ffffff; height: 4px; font-size: 0; line-height: 0;">
                    <div style="height: 4px; background: linear-gradient(90deg, #ff6600, #ff8533, #ff6600);"></div>
                </td>
            </tr>

            <!-- Newsletter Content -->
            <tr>
                <td class="email-body" style="background-color: #ffffff; padding: 32px 40px; font-size: 15px; line-height: 26px; color: #555;" class="padding-mobile">
                    <?= $body ?>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td style="background-color: #1a1a2e; padding: 24px 30px; text-align: center; border-radius: 0 0 12px 12px;">
                    <p style="margin: 0 0 6px; font-size: 12px; color: rgba(255,255,255,0.5);">
                        &copy; <?= date('Y') ?> <?= esc($siteName ?? 'Constructions Innovation') ?>. Tous droits réservés.
                    </p>
                    <?php if (!empty($unsubscribeLink)) : ?>
                        <p style="margin: 0; font-size: 11px;">
                            <a href="<?= $unsubscribeLink ?>" style="color: rgba(255,255,255,0.4);">Se désinscrire</a>
                        </p>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        <!--[if mso]></td></tr></table><![endif]-->

        <!-- Tracking Pixel -->
        <?= $tracker ?>
    </center>
</body>

</html>