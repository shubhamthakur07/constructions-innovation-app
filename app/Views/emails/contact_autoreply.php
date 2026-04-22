<!DOCTYPE html>
<html lang="fr" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml"
    xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <title>Message Reçu</title>
    <style>
        body, html { margin: 0 !important; padding: 0 !important; background-color: #f4f6f9; }
        * { -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt !important; mso-table-rspace: 0pt !important; }
        table { border-spacing: 0 !important; border-collapse: collapse !important; table-layout: fixed !important; margin: 0 auto !important; }
        img { -ms-interpolation-mode: bicubic; border: 0; outline: none; }
        a { text-decoration: none; }
        @media screen and (max-width: 600px) {
            .email-container { width: 100% !important; }
            .padding-mobile { padding-left: 20px !important; padding-right: 20px !important; }
        }
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    <center style="width: 100%; background-color: #f4f6f9; padding: 30px 0;">
        <div style="display: none; font-size: 1px; max-height: 0; max-width: 0; opacity: 0; overflow: hidden;">
            Merci de nous avoir contactés. Nous avons bien reçu votre message.
        </div>

        <!--[if mso]><table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="600"><tr><td><![endif]-->
        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
            style="max-width: 600px;" class="email-container">

            <!-- Header -->
            <tr>
                <td style="background: linear-gradient(135deg, #ff6600 0%, #ff8533 100%); padding: 36px 30px; text-align: center; border-radius: 12px 12px 0 0;">
                    <?php if (!empty($siteLogo)): ?>
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin: 0 auto 10px;">
                            <tr>
                                <td style="background-color: #ffffff; border-radius: 12px; padding: 10px 16px;">
                                    <img src="<?= esc($siteLogo) ?>" width="150" style="max-width: 180px; height: auto; display: block;" alt="<?= esc($siteName) ?>">
                                </td>
                            </tr>
                        </table>
                    <?php else: ?>
                        <h1 style="margin: 0; font-size: 24px; color: #fff; font-weight: 800;"><?= esc($siteName) ?></h1>
                    <?php endif; ?>
                    <p style="margin: 6px 0 0; color: rgba(255,255,255,0.85); font-size: 13px; font-weight: 500;">Accusé de réception</p>
                </td>
            </tr>

            <!-- Icon + Title -->
            <tr>
                <td style="background-color: #ffffff; padding: 40px 40px 20px; text-align: center;" class="padding-mobile">
                    <h2 style="margin: 0 0 6px; font-size: 22px; color: #1a1a2e; font-weight: 700;">Message Reçu</h2>
                    <p style="margin: 0; color: #999; font-size: 13px;">Nous vous répondrons dans les plus brefs délais</p>
                </td>
            </tr>

            <!-- Message -->
            <tr>
                <td style="background-color: #ffffff; padding: 10px 40px 20px; font-size: 15px; line-height: 26px; color: #555; text-align: center;" class="padding-mobile">
                    <p style="margin: 0 0 12px;">Bonjour <strong style="color: #1a1a2e;"><?= esc($name) ?></strong>,</p>
                    <p style="margin: 0 0 12px;">Merci de nous avoir contactés. Nous avons bien reçu votre message concernant <strong style="color: #1a1a2e;">"<?= esc($subject) ?>"</strong>.</p>
                    <p style="margin: 0;">Notre équipe examinera votre demande et reviendra vers vous dès que possible.</p>
                </td>
            </tr>

            <!-- Response time badge -->
            <tr>
                <td style="background-color: #ffffff; padding: 10px 40px 30px; text-align: center;" class="padding-mobile">
                    <div style="display: inline-block; background: #f8f9fa; border: 1px solid #eee; border-radius: 50px; padding: 10px 24px; font-size: 13px; color: #666;">
                        Délai de réponse : <strong style="color: #ff6600;">24-48h</strong>
                    </div>
                </td>
            </tr>

            <!-- Divider -->
            <tr>
                <td style="background-color: #ffffff; padding: 0 40px;" class="padding-mobile">
                    <div style="height: 1px; background: linear-gradient(90deg, transparent, #eee, transparent);"></div>
                </td>
            </tr>

            <!-- Contact Info -->
            <tr>
                <td style="background-color: #ffffff; padding: 24px 40px 30px; text-align: center;" class="padding-mobile">
                    <p style="margin: 0 0 6px; font-weight: 700; color: #1a1a2e; font-size: 14px;"><?= esc($siteName) ?></p>
                    <?php if (!empty($siteAddress)): ?>
                        <p style="margin: 0 0 4px; font-size: 13px; color: #888;"><?= esc($siteAddress) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($sitePhone)): ?>
                        <p style="margin: 0; font-size: 13px; color: #888;"><?= esc($sitePhone) ?></p>
                    <?php endif; ?>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td style="background-color: #1a1a2e; padding: 24px 30px; text-align: center; border-radius: 0 0 12px 12px;">
                    <p style="margin: 0 0 4px; font-weight: 700; color: #fff; font-size: 13px;"><?= esc($siteName) ?></p>
                    <p style="margin: 0; font-size: 11px; color: rgba(255,255,255,0.35);">&copy; <?= date('Y') ?> <?= esc($siteName) ?>. Tous droits réservés.</p>
                </td>
            </tr>
        </table>
        <!--[if mso]></td></tr></table><![endif]-->
    </center>
</body>

</html>