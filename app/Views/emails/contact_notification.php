<!DOCTYPE html>
<html lang="fr" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Nouveau Message</title>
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
            Nouveau message de <?= esc($name) ?> via le formulaire de contact.
        </div>

        <!--[if mso]><table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="600"><tr><td><![endif]-->
        <table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
            style="max-width: 600px;" class="email-container">

            <!-- Header -->
            <tr>
                <td style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); padding: 30px; text-align: center; border-radius: 12px 12px 0 0;">
                    <?php if (!empty($siteLogo)): ?>
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin: 0 auto 10px;">
                            <tr>
                                <td style="background-color: #ffffff; border-radius: 12px; padding: 10px 16px;">
                                    <img src="<?= esc($siteLogo) ?>" width="150" style="max-width: 180px; height: auto; display: block;" alt="<?= esc($siteName ?? 'Logo') ?>">
                                </td>
                            </tr>
                        </table>
                    <?php endif; ?>
                    <h1 style="margin: 0; font-size: 20px; color: #fff; font-weight: 700;">
                        <span style="color: #ff6600;">Nouveau</span> Message
                    </h1>
                    <p style="margin: 6px 0 0; color: rgba(255,255,255,0.5); font-size: 12px;">Reçu via le formulaire de contact</p>
                </td>
            </tr>

            <!-- Sender Card -->
            <tr>
                <td style="background-color: #ffffff; padding: 30px 40px 20px;" class="padding-mobile">
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                        style="background-color: #f8f9fa; border-radius: 10px; border: 1px solid #eee;">
                        <tr>
                            <td style="padding: 16px;">
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                    <tr>
                                        <td width="44" style="vertical-align: top; padding-right: 14px;">
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($name) ?>&background=ff6600&color=fff&size=88&rounded=true&bold=true"
                                                alt="" width="44" height="44" style="border-radius: 50%; display: block;">
                                        </td>
                                        <td style="vertical-align: middle;">
                                            <div style="font-size: 16px; font-weight: 700; color: #1a1a2e;"><?= esc($name) ?></div>
                                            <div style="font-size: 13px; color: #ff6600; margin-top: 2px;">
                                                <a href="mailto:<?= esc($email) ?>" style="color: #ff6600;"><?= esc($email) ?></a>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <!-- Subject -->
            <tr>
                <td style="background-color: #ffffff; padding: 10px 40px 6px;" class="padding-mobile">
                    <p style="margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #aaa; font-weight: 700;">Sujet</p>
                </td>
            </tr>
            <tr>
                <td style="background-color: #ffffff; padding: 0 40px 20px;" class="padding-mobile">
                    <p style="margin: 0; font-size: 17px; font-weight: 700; color: #1a1a2e;"><?= esc($subject) ?></p>
                </td>
            </tr>

            <!-- Divider -->
            <tr>
                <td style="background-color: #ffffff; padding: 0 40px;" class="padding-mobile">
                    <div style="height: 1px; background: linear-gradient(90deg, #ff6600, #eee, transparent);"></div>
                </td>
            </tr>

            <!-- Message -->
            <tr>
                <td style="background-color: #ffffff; padding: 20px 40px 6px;" class="padding-mobile">
                    <p style="margin: 0; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #aaa; font-weight: 700;">Message</p>
                </td>
            </tr>
            <tr>
                <td style="background-color: #ffffff; padding: 8px 40px 30px; font-size: 15px; line-height: 26px; color: #555;" class="padding-mobile">
                    <?= nl2br(esc($message)) ?>
                </td>
            </tr>

            <!-- Reply CTA -->
            <tr>
                <td style="background-color: #ffffff; padding: 0 40px 30px; text-align: center;" class="padding-mobile">
                    <a href="mailto:<?= esc($email) ?>?subject=Re: <?= rawurlencode($subject) ?>"
                        style="display: inline-block; background: linear-gradient(135deg, #ff6600, #ff8533); color: #fff; padding: 13px 34px; border-radius: 50px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 15px rgba(255,102,0,0.3);">
                        ↩ Répondre
                    </a>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td style="background-color: #1a1a2e; padding: 20px 30px; text-align: center; border-radius: 0 0 12px 12px;">
                    <p style="margin: 0 0 4px; font-size: 12px; color: rgba(255,255,255,0.5);">
                        &copy; <?= date('Y') ?> <?= esc($siteName ?? 'Constructions Innovation') ?>
                    </p>
                    <p style="margin: 0; font-size: 11px; color: rgba(255,255,255,0.3);">Envoyé automatiquement depuis votre site web.</p>
                </td>
            </tr>
        </table>
        <!--[if mso]></td></tr></table><![endif]-->
    </center>
</body>

</html>