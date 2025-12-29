// Language translations for Pully platform
// Usage: <span data-translate="key"></span> or <input data-translate-placeholder="key">
// Call updateTranslations() after changing language.
const translations = {
    tk: {
        // Navigation
        "about": "Kompaniýa",
        "contacts": "Habarlaşmak",
        "services": "Hyzmatlar",
        "replenish": "Balansy doldurmak",
        "information": "Maglumat",
        "login": "Giriş",
        "register": "Agza bol",
        "profile": "Profil",
        "logout": "Çykmak",

        // Operators
        "operators.names.1": "TMCELL",
        "operators.names.2": "Türkmen Telecom",
        "operators.names.3": "AŞTU",
        "operators.names.4": "Callola",
        "operators.names.5": "Belet Film",
        "operators.names.6": "Wi-Fi",

        // General
        "pages.operators.title": "Hyzmaty saýlaň",
        "badges.new": "Täze",
        "loading.services": "Hyzmatlary ýükleýäris...",
        "replenish_btn": "Töle",
        "pay_from_balance_btn": "Balansdan Töle",
        "phone_error": "Nädogry telefon belgi",
        "minimum_pay": "Bellinen limitden az bolmaly däl",

        // Payment
        "payment_success": "Töleg üstünlikli tamamlandy!",
        "return_home": "Baş sahypa gaýt",
        "payment_failed": "Töleg şowsuz boldy",
        "try_again": "Täzeden synanyş",
        "thank_you": "Tölegiňiz üçin sagboluň. Sargydyňyz işlenilýär.",
        "order_number": "Sargyt belgisi:",
        "amount": "Möçberi:",
        "currency": "rub",
        "email_notification": "Töleg hakynda habarnama elektron poçtaňyza iberildi.",

        // Payment page specific keys
        "pay.button_pay": "Töle",
        "pay.button_pay_remaining": "Töle",
        "pay.button_login": "Giriş edip töle",
        "pay.terms_service": "Hyzmat şertleri",
        "pay.privacy_policy": "Gizlinlik syýasaty",
        "pay.rub_from_balance": "₽ balansdan",

        // Amount label (dynamic currency)
        "amount_label": "Mukdar (TMT):",

        // Payment page specific keys
        "pay.button_pay": "Töle",
        "pay.button_pay_remaining": "Töle",
        "pay.button_login": "Giriş edip töle",
        "pay.terms_service": "Hyzmat şertleri",
        "pay.privacy_policy": "Gizlinlik syýasaty",
        "pay.rub_from_balance": "₽ balansdan",

        // Agreement text
        "agreement_text": "Men <a href=\"/pages/oferta.html?v=1.0.4\" target=\"_blank\">şertnamanyň şertlerine</a> we <a href=\"/pages/privacy.html?v=1.0.4\" target=\"_blank\">gizlinlik syýasatyna</a> razylaşýaryn",
        // Amount label (dynamic currency)
        "amount_label": "Mukdar (TMT):",

        // Register
        "register.title": "Agza bolmak",
        "register.subtitle": "Öz hasabyňyzy dörediň we artykmaçlyklary ulanyn",
        "register.referral_bonus": "🎉 Bonus!",
        "register.referral_text": "Siz {referrer} tarapyndan çagyrylýarsyňyz. Agza bolanyňyzdan soň ikimize hem +{bonus} TMT bonus!",
        "register.name_label": "Doly adyňyz",
        "register.name_placeholder": "Adyňyzy we familiýaňyzy giriziň",
        "register.phone_label": "Telefon belgiňiz",
        "register.phone_placeholder": "+7 yada +993 bilen başlaýan belgi",
        "register.phone_note": "Mysal: +7xxxxxxxxxx yada +993xxxxxxxx",
        "register.password_label": "Açarsöz",
        "register.password_placeholder": "Azyndan {min} harp",
        "register.password_note": "Azyndan {min} simwol, harp ýa-da san bolmaly",
        "register.referral_label": "Çagyryş kody (hökmany däl)",
        "register.referral_placeholder": "Dostuňyzyň nickname",
        "register.referral_note": "Dogrudan çagyryş kody beren bolsaňyz, ikiňize hem +{bonus} TMT bonus!",
        "register.submit_btn": "Agza bolmak",
        "register.have_account": "Eýýäm hasabyňyz barmy?",
        "register.login_link": "Giriş ediň",

        // Login
        "login.title": "Giriş",
        "login.subtitle": "Öz hasabyňyza giriň",
        "login.phone_label": "Telefon belgiňiz",
        "login.phone_placeholder": "+7 yada +993 bilen başlaýan belgi",
        "login.phone_note": "Hasabyny döredeniňizdäki telefon belgini ulanyň",
        "login.password_label": "Açarsöz",
        "login.password_placeholder": "Açarsözi giriziň",
        "login.submit_btn": "Giriş et",
        "login.forgot_password": "Açarsözi ýatdan çykardym",
        "login.or": "ýa-da",
        "login.no_account": "Hasabyňyz ýokmy?",
        "login.register_link": "Agza bolyň",
        "login.phone_error": "Telefon belgi dogry formatda däl",
        "login.password_required": "Açarsöz hökman",
        "error.user_not_found": "Ulanyjy tapylmady",
        "error.invalid_password": "Nädogry açarsöz",

        // Forgot Password
        "forgot.title": "Açarsözi täzelemek",
        "forgot.subtitle": "Telefon belgiňizi giriziň, size täzeleme kody iberis",
        "forgot.phone_label": "Telefon belgiňiz",
        "forgot.phone_placeholder": "Hasabyny döredeniňizdäki telefon belgi",
        "forgot.phone_note": "Hasabyny döredeniňizdäki telefon belgini giriziň",
        "forgot.send_code": "Täzeleme kody iber",
        "forgot.code_label": "Täzeleme kody",
        "forgot.code_placeholder": "SMS-de gelen kody giriziň",
        "forgot.code_note": "Öňki ädimde görnüşen kody giriziň",
        "forgot.new_password_label": "Täze açarsöz",
        "forgot.new_password_placeholder": "Azyndan {min} harp",
        "forgot.password_note": "Azyndan {min} simwol, harp ýa-da san bolmaly",
        "forgot.confirm_password_label": "Açarsözi tassyklaň",
        "forgot.confirm_password_placeholder": "Täze açarsözi gaýtalaň",
        "forgot.reset_password": "Açarsözi täzele",
        "forgot.back_to_login": "← Giriş sahypasyna gaýt",
        "forgot.register_instead": "Täze hasap döret",

        // Validation
        "validation.name_min": "Adyňyz azyndan 2 harp bolmaly",
        "validation.phone": "Telefon belgi dogry formatda däl",
        "validation.password_min": "Açarsöz azyndan 6 harp bolmaly",

        // Profile
        "profile.title": "Meniň hasabym",
        "profile.phone": "Telefon",
        "profile.balance": "TMT (Manat)",
        "profile.yes": "Hawa",
        "profile.no": "Ýok",
        "profile.first_topup_badge": "🎁 Ilkinji tölegiňi et we {bonus_topup} manat gazan!",

        // Payment page
        "phone_label_own": "Öz Telefon belgiňiz:",
        "phone_placeholder_own": "+7",
        "phone_label_to_pay": "Pul salynmaly telefon belgi:",
        "phone_home_label_to_pay": "Pul salynmaly öý telefon belgi:",
        "phone_placeholder": "+993",
        "amount_placeholder": "Mukdary giriziň",

        // Authentication prompt
        "auth_prompt.title": "🎯 Giriş ediň we artykmaç mümkinçilikleri alyň!",
        "auth_prompt.subtitle": "Giriş edeniňizden soň:",
        "auth_prompt.feature_1": "✅ Öz balansyňyz bilen töleg",
        "auth_prompt.feature_2": "🎁 Çagyryş bonusy (her dost üçin +{bonus} TMT)",
        "auth_prompt.feature_3": "📊 Töleg taryhy",
        "auth_prompt.feature_4": "⚡ Çalt töleg (maglumatlary ýatda saklamak)",
        "auth_prompt.login_btn": "Giriş et",
        "auth_prompt.register_btn": "Agza bol",
        "auth_prompt.optional": "💡 Giriş edeniňizden soň balansyňyz bilen töleg edip, bonus alyp bilersiňiz",
        "auth_prompt.login_link": "Giriş et",

        // Payment methods
        "payment.method_selection": "Töleg usulyny saýlaň:",
        "payment.method_balance": "Balansdan töle",
        "payment.method_card": "Kart bilen töle",
        "payment.method_mixed": "Garyşyk töleg",
        "payment.balance_available": "Elýeterli balans: {amount}",
        "payment.balance_insufficient": "Balansyňyz ýeterlik däl. {link}Balansy artdyryň{/link}",
        "payment.card_description": "Visa, MasterCard, RUB, USD, TRY",
        "payment.mixed_description": "Balans + kart",
        "amount_label_currency": "Mukdar ({currency}):",

        // Mixed payment buttons
        "payment.btn_full_card": "Töle ({amount})",
        "payment.btn_full_balance": "Balansdan töle ({amount})",
        "payment.btn_mixed": "Töle {card_amount} + balansdan {balance_amount}",
        "payment.mixed_breakdown": "Kart: {card_amount} + Balans: {balance_amount}",
        "payment.choose_amount": "Mukdary saýlaň",
        "payment.card_payment": "Kart töleg",
        "payment.balance_payment": "Balans töleg",

        // Top-up page
        "topup.title": "Balans artdyrmak",
        "topup.current_balance": "Häzirki balansyňyz: {amount}",
        "topup.coming_soon": "Bu sahypa biz doly işläp dürýäris...",
        "topup.back_to_profile": "← Hasaba gaýt",

        // Verify login page
        "verify_login.title": "Giriş Ýalňyşlygy",
        "verify_login.token_not_found": "Giriş üçin belgi tapylmady. Baglanyşygyňyzy barlaň.",
        "verify_login.token_invalid": "Giriş belgisi nädogry ýa-da möhleti geçen. Täzeden tassyklamagy haýyş edýäris.",
        "verify_login.system_error": "Ulgam ýalňyşlygy ýüze çykdy. Administradora ýüz tutuň.",
        "verify_login.home_button": "Baş sahypa",

        // Static pages
        "static.privacy_title": "Gizlinlik syýasaty",
        "static.payment_methods_title": "Töleg usullary",
        "static.oferta_title": "Şertnama-oferta",

        // Payment processing errors
        "payment_errors.field_missing": "Hökmany meýdan ýok: {field}",
        "payment_errors.agreement_required": "Şert-şertnamanylary kabul etmeli",
        "payment_errors.minimum_amount": "Iň az mukdar 1 TMT",
        "payment_errors.login_required_balance": "Balansdan tölemek üçin hasaba girmeli",
        "payment_errors.user_not_found": "Ulanyjy tapylmady",
        "payment_errors.insufficient_balance": "Balansda ýeterlik pul ýok",
        "payment_errors.login_required_mixed": "Garyşyk töleg üçin hasaba girmeli",
        "payment_errors.invalid_mixed_amounts": "Garyşyk töleg üçin nädogry mukdarlar",
        "payment_errors.mixed_sum_mismatch": "Bölekleriň jemi umumy mukdara gabat gelmeýär",
        "payment_errors.insufficient_mixed_balance": "Garyşyk töleg üçin balansda ýeterlik pul ýok",
        "payment_errors.balance_deduction_failed": "Balansdan pul aýyryp bolmady",
        "payment_errors.transaction_creation_failed": "Amaly döredip bolmady",
        "payment_errors.payment_processing_failed": "Töleg işlemekde ýalňyşlyk: {error}",
        "payment_errors.mixed_payment_failed": "Garyşyk töleg işlemekde ýalňyşlyk: {error}",

        // Validation errors
        "validation.phone_invalid": "Nädogry telefon belgisi!",
        "validation.phone_own_invalid": "Siziň telefon belgiňiz nädogry!",
        "validation.amount_required": "Mukdar hökmany",
        "validation.amount_min": "Iň az mukdar {min} TMT",
        "validation.amount_max": "Iň köp mukdar {max} TMT",
        "validation.phone_required": "Telefon belgi hökmany",
        "validation.phone_format": "+993 bilen başlaýan 8 san giriziň",
        "validation.phone_own_required": "Siziň telefon belgiňiz hökmany",
        "validation.phone_own_format": "+7 bilen başlaýan 10 san giriziň",
        "validation.form_error": "Formanı doldurmakda ýalňyşlyk bar",

        // Exchange rate errors
        "exchange.api_error": "Kurs alyp bolmady: {error}",
        "exchange.connection_error": "Kurs alyp bolmady: {error}",
        "exchange.unknown_error": "Näbelli ýalňyşlyk",

        // General messages
        "messages.saved_data_load_failed": "Saklanan maglumat ýüklenip bilmedi",
        "messages.link_copied": "Çagyryş linki göçürildi!",
        "messages.clear_form_confirm": "Formanı arassalamak isleýärsiňizmi?",
        "messages.loading": "Ýüklenýär...",
        "messages.processing": "Işlenýär...",
        "messages.success": "Üstünlik!",
        "messages.error": "Ýalňyşlyk!",

        // Success messages
        "success.correct_amount": "✓ Dogry mukdar",
        "success.correct_phone": "✓ Dogry telefon belgi",
        "success.copied": "✓ Göçürildi",

        // Amount validation messages
        "validation.amount_too_low": "❌ Mukdar çynak däl. Minimum: {rub} ruble ({tmt} TMT)",
        "validation.amount_valid": "✅ Mukdar dogry",
        "validation.amount_invalid": "Nädogry mukdar",
        "validation.minimum_amount_required": "Minimum mukdar {rub} ruble ({tmt} TMT) gerek",
        "validation.minimum_balance_required": "Minimum 20 TMT balans gerek",
        "validation.insufficient_balance": "Balansyňyz bu mukdar üçin ýeterlik däl",

        // Copy actions
        "actions.copy_link": "Linki göçür",
        "actions.link_copied": "Link göçürildi!",

        // Balance messages
        "balance.insufficient": "Balansyňyz bu mukdar üçin ýeterlik däl",
        "balance.insufficient_mixed": "Garyşyk töleg üçin ýeterlik balans ýok",

        // Phone Verification Messages
        "verification.title": "Telefon belgini tassyklaň",
        "verification.subtitle": "Size jaň ederis, jaň belgiňizi giriziň",
        "verification.enter_code": "4 sanly kody giriziň",
        "verification.code_placeholder": "0000",
        "verification.verify_button": "Tassykla",
        "verification.resend_button": "Täzeden iber",
        "verification.countdown": "Täzeden ibermek üçin garaşyň: {seconds}s",
        "verification.code_sent": "Tassyklama kody iberildi",
        "verification.invalid_code": "Nädogry kod. Täzeden synanyşyň",
        "verification.expired_code": "Kodyň möhleti gutardy. Täzeden iber",
        "verification.too_many_attempts": "Köp synanyşyk edildi. Täzeden agza boluň",
        "verification.call_incoming": "Size jaň gelýär... Jaň belgiňizi ýazyň",
        "verification.processing": "Tassyklanýar...",
        "verification.success": "Telefon belgisi tassyklandy!",
        "verification.failed": "Tassyklama şowsuz boldy. Täzeden synanyşyň",

        // Verification Error Messages
        "error.phone_not_verified": "Telefon belgiňizi tassyklaň",
        "error.phone_exists": "Bu telefon belgisi öň ulanylýar",
        "error.verification_expired": "Tassyklama möhleti gutardy",
        "error.verification_failed": "Tassyklama şowsuz boldy",
        "error.nickname_not_exists": "Beýle çagyryş kody ýok, kody barlaň ýa-da boş goýuň",
        "error.too_many_requests": "Hasabyňyzdan köp sorag gelýär. Soňrak synanyşyň.",

        // Additional Verification Messages
        "verify_title": "📞 Telefon belgini tassykla",
        "verify_instruction": "Size jaň edýäris. Jaňdaky kody diňläň.",
        "verify_button": "✔ Tassykla",
        "resend_button": "🔁 Täzeden iber",
        "back_register": "← Agza bolmaga gaýt",
        "pin_placeholder": "____",
        "pin_required": "4 sanly kod giriziň",
        "verify_success": "Kod dogry! Geçirilýär...",
        "verify_failed": "Kod nädogry",
        "code_resent": "Täze kod iberildi",
        "resend_failed": "Kod iberilmedi",
        "network_error": "Ulgam ýalňyşlygy",
        "can_resend": "Täzeden kod iberip bolýar",
        "loading": "Barlanýar...",
        "common.loading": "Garaşyň...",
        "try_again_text": "Täzeden synanyşyň",

        // Profile Page Components
        "profile.page_title": "Meniň hasabym",
        "profile.nickname": "Nickname",
        "profile.member_since": "Agza bolandygym",
        "profile.account_management": "Hasap dolandyryşy",
        "profile.current_nickname": "Häzirki nickname",
        "profile.change_nickname": "Nickname üýtget (diňe bir gezek)",
        "profile.update": "Täzele",
        "profile.nickname_changed": "Nickname öňden üýtgedildi. Gaýtadan üýtgedip bolmaýar.",
        "profile.referral_system": "Çagyryş ulgamy",
        "profile.invited_people": "Çagyrlan adamlar",
        "profile.people": "adam",
        "profile.earned_bonus": "Gazanan bonus",
        "profile.invited_by": "Sizi çagyran",
        "profile.referral_link": "Siziň çagyryş linkiňiz:",
        "profile.copy": "Göçür",
        "profile.referral_link_copy_text": '📲 Saýt arkaly TMCELL we WiFi töleglerini daşary ýurtdan derrew geçir! \n💳 Tölegler Bank karty arkaly 24/7. \n🎁 Registrasiýa bol we ilkinji tölegiňde {bonus_topup} manat bonus al hem-de her dosdyňy çagyranyňada {bonus_ref} manat al! Meniň salgym: {reflink}',
        "profile.referral_info": "Bu linki dostlaryňyza iberiň. Olar agza bolanda size {bonus_ref} manat olara {bonus_topup} manat beriler!",
        "profile.balance_operations": "Balans amalları",
        "profile.current_balance": "Häzirki balans",
        "profile.make_payment": "Töleg et",
        "profile.support": "Goldaw",
        "profile.logout_confirm": "Hasapdan çykmak isleýärsiňizmi?",
        "profile.logout_button": "Hasapdan çyk",
        "profile.balance_label": "TMT (Manat)",
        "profile.no_payments": "Şu wagta çenli töleg ýok.",
        "profile.first_payment": "Ilkinji tölegiňizi ediň",
        "profile.payment_id": "Töleg ID",
        "profile.recipient_phone": "Alyjy telefon",
        "profile.amount": "Mukdar",
        "profile.currency": "Walyuta",
        "profile.status": "Status",
        "profile.date": "Sene",
        "profile.status_paid": "✅ Tölenildi",
        "profile.status_pending": "⏳ Garaşylýar",
        "profile.status_failed": "❌ Şowsuz",
        "profile.status_processing": "🚀 Işlenilýär",
        "profile.status_refunded": "🔄 Gaýtaryldy",

        // Profile Payment History
        "profile.payment_history": "Töleg taryhy",
        "profile.payment_history.empty": "Heniz töleg etmediňiz",
        "profile.payment_history.date": "Senesi",
        "profile.payment_history.type": "Görnüşi",
        "profile.payment_history.amount": "Mukdary",
        "profile.payment_history.status": "Ýagdaýy",
        "profile.payment_history.recipient": "Alyş",
        "profile.payment_history.status.completed": "Tamamlandy",
        "profile.payment_history.status.pending": "Garaşylýar",
        "profile.payment_history.status.failed": "Şowsuz",

        // Placeholder texts
        "placeholder.enter_nickname": "Nickname giriziň",

        // Tooltip texts
        "tooltip.copy_link": "Linki göçürildi et",
        "tooltip.balance": "Siziň häzirki balansynyz",

        // Currency names
        "currency.tmt": "manat",
        "currency.try": "Türk lirasy",
        "currency.rub": "Rus rubly",
        "currency.usd": "Amerikan dollary",
        "currency.eur": "ýewro",

        // Popup messages
        "popupTitle": "Instagram-da konkurs! 🎊",
        "popupDescription": "🎁 pully.ru instagram sahypamyzda 2000 manat baýrak ýeňijilere garaşýar, pursaty elden berme!",
        "details": "Doly maglumat",

        //FAQ
        "faq_title": "Кöp berilýän soraglar",
        "faq_search_placeholder": "Soraglary gözle...",
        "faq_search_button": "Gözle",
        "all": "Hemmesi",
        "faq_payments": "Tölegler",
        "faq_security": "Howpsuzlyk",
        "faq_account": "Akkaunt",
        "faq_q1": "TMCELL nädip doldurmaly?",
        "faq_a1": "Balansyňyzy «TMCELL» bölümi arkaly dolduryp bilersiňiz. Nomer halkara formatda bolmaly (+993 xx xxxxxx). Bank kartlary we elektron gapjyklar bilen dolduryp bolýar.",
        "faq_q2": "WiFi nädip doldurmaly?",
        "faq_a2": "Balansyňyzy operatoruňyza görä «Türkmen Telecom» ýa-da «AŞTU» bölümleri arkaly dolduryp bilersiňiz. «AŞTU» diňe Aşgabat şäherinde işleýär. Eger telefon belgiňiz welaýatlara degişli bolsa onda «Türkmen Telecom» ulanyň. Nomer halkara formatda bolmaly (+993 xxx xxxxx). Şäheriň kody üçin ýakyn telekom ofisine ýüz tutuň. Bank kartlary we elektron gapjyklar bilen dolduryp bolýar.",
        "faq_q3": "Siziň bilen nädip pul gazanmaly?",
        "faq_a3": "Referral ulgamymyz beýleki ulanyjylary çagyrmak arkaly pul gazanmaga kömek eder. Pul gazanmak üçin saýda hasap açyň, «Referral ulgamy» bölüminde siziň nikiňiz bolýar. Beýleki ulanyjylara registrasiýa wagty nikiňizi girizmegi ýa-da referral salgylanmaňyzy paýlaşyň. Her çagyrylan ulanyjy üçin {bonus_ref} manat alarsyňyz we çagyrylan ulanyjy hem {bonus_topup} manat alar. Has giňişleýin Telegram sahypamyzda <a href=\"https://t.me/{TELEGRAM_CHANNEL}\">{TELEGRAM_CHANNEL}</a>",
        "faq_q4": "Pul geçirmek näçe wagt alýar?",
        "faq_a4": "Adatça doldurma şol wagdyň özünde amala aşýar. Käbir ýagdaýlarda el bilen işlenilýär. Geçirimleriň statusy profiliňizde görkezilýär.",
        "faq_q5": "Geçirip bilmedik wagtymda wideo gollanma alyp bilerinmi?",
        "faq_a5": "Hawa, bizde <a href=\"https://t.me/{TELEGRAM_CHANNEL}\">{TELEGRAM_CHANNEL}</a> Telegram kanaly bar, täze gollanmalary we materiallary ýerleşdirýäris.",
        "faq_q6": "Wideo gollanma",

        "choose_payment_type": "Töleg usulyny saýlaň",
        "email_placeholder": "E-poçtaňyzy giriziň",
        "sbp": "SBP",
        "mir_card": "MIR karta",
        "email_error": "Dogry e-poçta adresini giriziň.",
        "please_select_region": "Ýaşaýan sebitinizi saýlaň",
        "region":"Sebitiňiz",
        "region_select":"sebiti saýlaň"
    },

    ru: {
        // Navigation
        "about": "О компании",
        "contacts": "Контакты",
        "services": "Услуги",
        "replenish": "Пополнение баланса",
        "information": "Информация",
        "login": "Войти",
        "register": "Регистрация",
        "profile": "Профиль",
        "logout": "Выйти",

        // Operators
        "operators.names.1": "TMCELL",
        "operators.names.2": "Туркмен Телеком",
        "operators.names.3": "АШТУ",
        "operators.names.4": "Callola",
        "operators.names.5": "Belet Film",
        "operators.names.6": "Wi-Fi",

        // General
        "pages.operators.title": "Выберите услугу",
        "badges.new": "Новый",
        "loading.services": "Услуги загружаются...",
        "replenish_btn": "Пополнить",
        "phone_error": "Неверный номер телефона",
        "minimum_pay": "Не менее установленного лимита",

        // Payment
        "payment_success": "Оплата успешно завершена!",
        "pay_from_balance_btn": "Оплатить с баланса",
        "return_home": "Вернуться на главную",
        "payment_failed": "Платеж не выполнен",
        "try_again": "Повторить",
        "thank_you": "Спасибо за ваш платеж. Ваш заказ обрабатывается.",
        "order_number": "Номер заказа:",
        "amount": "Сумма:",
        "currency": "руб",
        "email_notification": "Уведомление о платеже отправлено на вашу электронную почту.",

        // Payment page specific keys
        "pay.button_pay": "Оплатить",
        "pay.button_pay_remaining": "Оплатить",
        "pay.button_login": "Войти и оплатить",
        "pay.terms_service": "Условия обслуживания",
        "pay.privacy_policy": "Политика конфиденциальности",
        "pay.rub_from_balance": "₽ с баланса",

        // Amount label (dynamic currency)
        "amount_label": "Сумма (TMT):",

        // Payment page specific keys
        "pay.button_pay": "Оплатить",
        "pay.button_pay_remaining": "Оплатить",
        "pay.button_login": "Войти и оплатить",
        "pay.terms_service": "Условия обслуживания",
        "pay.privacy_policy": "Политика конфиденциальности",
        "pay.rub_from_balance": "₽ с баланса",

        // Agreement text
        "agreement_text": "Я согласен с <a href=\"/pages/oferta.html?v=1.0.4\" target=\"_blank\">условиями оферты</a> и <a href=\"/pages/privacy.html?v=1.0.4\" target=\"_blank\">политикой конфиденциальности</a>",
        // Amount label (dynamic currency)
        "amount_label": "Сумма (TMT):",

        // Register
        "register.title": "Регистрация",
        "register.subtitle": "Создайте свой аккаунт и пользуйтесь преимуществами",
        "register.referral_bonus": "🎉 Бонус!",
        "register.referral_text": "Вас пригласил {referrer}. После регистрации вы оба получите +{bonus} TMT бонус!",
        "register.name_label": "Ваше полное имя",
        "register.name_placeholder": "Введите имя и фамилию",
        "register.phone_label": "Ваш номер телефона",
        "register.phone_placeholder": "Номер, начинающийся с +7 или +993",
        "register.phone_note": "Пример: +7xxxxxxxxxx или +993xxxxxxxx",
        "register.password_label": "Пароль",
        "register.password_placeholder": "Минимум {min} символов",
        "register.password_note": "Минимум {min} символов, буквы или цифры",
        "register.referral_label": "Код приглашения (необязательно)",
        "register.referral_placeholder": "Никнейм друга",
        "register.referral_note": "Если у вас есть код приглашения, вы оба получите +{bonus} TMT бонус!",
        "register.submit_btn": "Зарегистрироваться",
        "register.have_account": "Уже есть аккаунт?",
        "register.login_link": "Войти",

        // Login
        "login.title": "Вход",
        "login.subtitle": "Войдите в свой аккаунт",
        "login.phone_label": "Ваш номер телефона",
        "login.phone_placeholder": "Номер, начинающийся с +7 или +993",
        "login.phone_note": "Используйте номер, с которым создавали аккаунт",
        "login.password_label": "Пароль",
        "login.password_placeholder": "Введите ваш пароль",
        "login.submit_btn": "Войти",
        "login.forgot_password": "Забыли пароль?",
        "login.or": "или",
        "login.no_account": "Нет аккаунта?",
        "login.register_link": "Зарегистрируйтесь",
        "login.phone_error": "Номер телефона в неправильном формате",
        "login.password_required": "Пароль обязателен",
        "error.user_not_found": "Пользователь не найден",
        "error.invalid_password": "Неверный пароль",

        // Forgot Password
        "forgot.title": "Восстановление пароля",
        "forgot.subtitle": "Введите ваш номер телефона, мы отправим код восстановления",
        "forgot.phone_label": "Ваш номер телефона",
        "forgot.phone_placeholder": "Номер, с которым создавали аккаунт",
        "forgot.phone_note": "Введите номер телефона, с которым создавали аккаунт",
        "forgot.send_code": "Отправить код восстановления",
        "forgot.code_label": "Код восстановления",
        "forgot.code_placeholder": "Введите код из SMS",
        "forgot.code_note": "Введите код, показанный на предыдущем шаге",
        "forgot.new_password_label": "Новый пароль",
        "forgot.new_password_placeholder": "Минимум {min} символов",
        "forgot.password_note": "Минимум {min} символов, буквы или цифры",
        "forgot.confirm_password_label": "Подтвердите пароль",
        "forgot.confirm_password_placeholder": "Повторите новый пароль",
        "forgot.reset_password": "Сбросить пароль",
        "forgot.back_to_login": "← Вернуться ко входу",
        "forgot.register_instead": "Создать новый аккаунт",

        // Validation
        "validation.name_min": "Имя должно содержать минимум 2 символа",
        "validation.phone": "Номер телефона в неправильном формате",
        "validation.password_min": "Пароль должен содержать минимум 6 символов",

        // Profile
        "profile.title": "Мой профиль",
        "profile.phone": "Телефон",
        "profile.balance": "TMT (Манат)",
        "profile.yes": "Да",
        "profile.no": "Нет",
        "profile.first_topup_badge": "🎁 Соверши первый платёж и получи {bonus_topup} манат!",


        // Payment page
        "phone_label_own": "Ваш номер телефона:",
        "phone_placeholder_own": "+7",
        "phone_label_to_pay": "Номер телефона получателя:",
        "phone_home_label_to_pay": "Номер домашнего телефона получателя:",
        "phone_placeholder": "+993",
        "amount_placeholder": "Введите сумму",

        // Authentication prompt
        "auth_prompt.title": "🎯 Войдите и получите дополнительные возможности!",
        "auth_prompt.subtitle": "После входа:",
        "auth_prompt.feature_1": "✅ Оплата со своего баланса",
        "auth_prompt.feature_2": "🎁 Реферальный бонус (за каждого друга +{bonus} TMT)",
        "auth_prompt.feature_3": "📊 История платежей",
        "auth_prompt.feature_4": "⚡ Быстрые платежи (data saving)",
        "auth_prompt.login_btn": "Войти",
        "auth_prompt.register_btn": "Регистрация",
        "auth_prompt.optional": "💡 После входа вы сможете оплачивать с баланса и получать бонусы",
        "auth_prompt.login_link": "Войти",

        // Payment methods
        "payment.method_selection": "Выберите способ оплаты:",
        "payment.method_balance": "Оплатить с баланса",
        "payment.method_card": "Оплатить картой",
        "payment.method_mixed": "Смешанная оплата",
        "payment.balance_available": "Доступный баланс: {amount}",
        "payment.balance_insufficient": "Недостаточно средств на балансе. {link}Пополнить баланс{/link}",
        "payment.card_description": "Visa, MasterCard, RUB, USD, TRY",
        "payment.mixed_description": "Баланс + карта",
        "amount_label_currency": "Сумма ({currency}):",

        // Mixed payment buttons
        "payment.btn_full_card": "Оплатить ({amount})",
        "payment.btn_full_balance": "Оплатить с баланса ({amount})",
        "payment.btn_mixed": "Оплатить {card_amount} + с баланса {balance_amount}",
        "payment.mixed_breakdown": "Картой: {card_amount} + Баланс: {balance_amount}",
        "payment.choose_amount": "Выберите сумму",
        "payment.card_payment": "Оплата картой",
        "payment.balance_payment": "Оплата с баланса",

        // Top-up page
        "topup.title": "Пополнение баланса",
        "topup.current_balance": "Ваш текущий баланс: {amount}",
        "topup.coming_soon": "Эта страница находится в разработке...",
        "topup.back_to_profile": "← Вернуться в профиль",

        // Verify login page
        "verify_login.title": "Ошибка входа",
        "verify_login.token_not_found": "Токен для входа не найден. Проверьте соединение.",
        "verify_login.token_invalid": "Токен входа недействителен или истек. Пожалуйста, попробуйте снова.",
        "verify_login.system_error": "Произошла системная ошибка. Обратитесь к администратору.",
        "verify_login.home_button": "На главную",

        // Static pages
        "static.privacy_title": "Политика конфиденциальности",
        "static.payment_methods_title": "Способы оплаты",
        "static.oferta_title": "Договор-оферта",

        // Payment processing errors
        "payment_errors.field_missing": "Отсутствует обязательное поле: {field}",
        "payment_errors.agreement_required": "Вы должны принять условия оферты",
        "payment_errors.minimum_amount": "Минимальная сумма 1 TMT",
        "payment_errors.login_required_balance": "Необходимо войти в систему для оплаты с баланса",
        "payment_errors.user_not_found": "Пользователь не найден",
        "payment_errors.insufficient_balance": "Недостаточно средств на балансе",
        "payment_errors.login_required_mixed": "Необходимо войти в систему для смешанной оплаты",
        "payment_errors.invalid_mixed_amounts": "Неверные суммы для смешанной оплаты",
        "payment_errors.mixed_sum_mismatch": "Сумма частей не соответствует общей сумме",
        "payment_errors.insufficient_mixed_balance": "Недостаточно средств на балансе для смешанной оплаты",
        "payment_errors.balance_deduction_failed": "Не удалось списать средства с баланса",
        "payment_errors.transaction_creation_failed": "Не удалось создать транзакцию",
        "payment_errors.payment_processing_failed": "Ошибка при обработке платежа: {error}",
        "payment_errors.mixed_payment_failed": "Ошибка при обработке смешанной оплаты: {error}",

        // Validation errors
        "validation.phone_invalid": "Неверный номер телефона!",
        "validation.phone_own_invalid": "Неверный ваш номер телефона!",
        "validation.amount_required": "Сумма обязательна",
        "validation.amount_min": "Минимальная сумма {min} TMT",
        "validation.amount_max": "Максимальная сумма {max} TMT",
        "validation.phone_required": "Номер телефона обязателен",
        "validation.phone_format": "Введите 8 цифр, начинающихся с +993",
        "validation.phone_own_required": "Ваш номер телефона обязателен",
        "validation.phone_own_format": "Введите 10 цифр, начинающихся с +7",
        "validation.form_error": "Ошибка при заполнении формы",

        // Exchange rate errors
        "exchange.api_error": "Ошибка при получении курса: {error}",
        "exchange.connection_error": "Ошибка при получении курса: {error}",
        "exchange.unknown_error": "Неизвестная ошибка",

        // General messages
        "messages.saved_data_load_failed": "Не удалось загрузить сохраненные данные",
        "messages.link_copied": "Реферальная ссылка скопирована!",
        "messages.clear_form_confirm": "Хотите очистить форму?",
        "messages.loading": "Загрузка...",
        "messages.processing": "Обработка...",
        "messages.success": "Успех!",
        "messages.error": "Ошибка!",

        // Success messages
        "success.correct_amount": "✓ Правильная сумма",
        "success.correct_phone": "✓ Правильный номер телефона",
        "success.copied": "✓ скопирована",

        // Amount validation messages
        "validation.amount_too_low": "❌ Сумма слишком мала. Минимум: {rub} рублей ({tmt} TMT)",
        "validation.amount_valid": "✅ Сумма корректна",
        "validation.amount_invalid": "Неверная сумма",
        "validation.minimum_amount_required": "Необходима минимальная сумма {rub} рублей ({tmt} TMT)",
        "validation.minimum_balance_required": "Необходимо минимум 20 TMT на балансе",
        "validation.insufficient_balance": "Недостаточно средств на балансе",

        // Copy actions
        "actions.copy_link": "Скопировать ссылку",
        "actions.link_copied": "Ссылка скопирована!",

        // Balance messages
        "balance.insufficient": "Недостаточно средств на балансе для этой суммы",
        "balance.insufficient_mixed": "Недостаточно баланса для смешанной оплаты",

        // Phone Verification Messages
        "verification.title": "Подтвердите номер телефона",
        "verification.subtitle": "Мы вам позвоним, введите код из звонка",
        "verification.enter_code": "Введите 4-значный код",
        "verification.code_placeholder": "0000",
        "verification.verify_button": "Подтвердить",
        "verification.resend_button": "Отправить снова",
        "verification.countdown": "До повторной отправки: {seconds} сек",
        "verification.code_sent": "Код подтверждения отправлен",
        "verification.invalid_code": "Неверный код. Попробуйте еще раз",
        "verification.expired_code": "Код устарел. Запросите новый",
        "verification.too_many_attempts": "Слишком много попыток. Зарегистрируйтесь заново",
        "verification.call_incoming": "Вам поступает звонок... Запишите код из номера",
        "verification.processing": "Проверяем...",
        "verification.success": "Номер телефона подтверждён!",
        "verification.failed": "Ошибка подтверждения. Попробуйте снова",

        // Ошибки верификации
        "error.phone_not_verified": "Подтвердите номер телефона",
        "error.phone_exists": "Этот номер уже используется",
        "error.verification_expired": "Срок верификации истёк",
        "error.verification_failed": "Ошибка верификации",
        "error.nickname_not_exists": "Пригласитель не найден. Проверьте ник или оставьте поле пустым",
        "error.too_many_requests": "Слишком много запросов. Попробуйте позже.",

        // Additional Verification Messages
        "verify_title": "📞 Подтверждение телефона",
        "verify_instruction": "Звоним вам. Прослушайте код в звонке.",
        "verify_button": "✔ Подтвердить",
        "resend_button": "🔁 Отправить снова",
        "back_register": "← Вернуться к регистрации",
        "pin_placeholder": "____",
        "pin_required": "Введите 4-значный код",
        "verify_success": "Код верен! Перенаправляем...",
        "verify_failed": "Неверный код",
        "code_resent": "Новый код отправлен",
        "resend_failed": "Код не отправлен",
        "network_error": "Ошибка системы",
        "can_resend": "Можно отправить код снова",
        "loading": "Проверяем...",
        "common.loading": "Пожалуйста, подождите...",
        "try_again_text": "Попробуйте снова",

        // Profile Page Components
        "profile.page_title": "Мой аккаунт",
        "profile.nickname": "Никнейм",
        "profile.member_since": "Участник с",
        "profile.account_management": "Управление аккаунтом",
        "profile.current_nickname": "Текущий никнейм",
        "profile.change_nickname": "Изменить никнейм (только один раз)",
        "profile.update": "Обновить",
        "profile.nickname_changed": "Никнейм уже был изменен. Нельзя изменить снова.",
        "profile.referral_system": "Реферальная система",
        "profile.invited_people": "Приглашенные люди",
        "profile.people": "человек",
        "profile.earned_bonus": "Заработанный бонус",
        "profile.invited_by": "Пригласил вас",
        "profile.referral_link": "Ваша реферальная ссылка:",
        "profile.copy": "Копировать",
        "profile.referral_link_copy_text": "📲 Оплачивай TMCELL и WiFi через сайт из-за рубежа мгновенно! \n💳 Платежи банковской картой 24/7. \n🎁 Зарегистрируйся и получи {bonus_topup} манат бонуса при первом платеже! Моя ссылка: {reflink}",
        "profile.referral_info": "Отправь эту ссылку друзьям. Когда они зарегистрируются, тебе начислят {bonus_ref} манат, а им {bonus_topup} манат!",
        "profile.balance_operations": "Операции с балансом",
        "profile.current_balance": "Текущий баланс",
        "profile.rub_equivalent": "В рублях",
        "profile.try_equivalent": "В турецких лирах",
        "profile.make_payment": "Совершить платеж",
        "profile.support": "Поддержка",
        "profile.logout_confirm": "Хотите выйти из аккаунта?",
        "profile.logout_button": "Выйти",
        "profile.balance_label": "TMT (Манат)",
        "profile.no_payments": "Платежей пока нет.",
        "profile.first_payment": "Совершите первый платеж",
        "profile.payment_id": "ID платежа",
        "profile.recipient_phone": "Телефон получателя",
        "profile.amount": "Сумма",
        "profile.currency": "Валюта",
        "profile.status": "Статус",
        "profile.date": "Дата",
        "profile.status_paid": "✅ Оплачено",
        "profile.status_pending": "⏳ Ожидание",
        "profile.status_failed": "❌ Ошибка",
        "profile.status_processing": "🚀 В обработке",
        "profile.status_refunded": "🔄 Возвращено",

        // Profile Payment History
        "profile.payment_history": "История платежей",
        "profile.payment_history.empty": "У вас ещё не было платежей",
        "profile.payment_history.date": "Дата",
        "profile.payment_history.type": "Тип",
        "profile.payment_history.amount": "Сумма",
        "profile.payment_history.status": "Статус",
        "profile.payment_history.recipient": "Получатель",
        "profile.payment_history.status.completed": "Завершён",
        "profile.payment_history.status.pending": "В обработке",
        "profile.payment_history.status.failed": "Ошибка",

        // Placeholder texts
        "placeholder.enter_nickname": "Введите никнейм",

        // Tooltip texts
        "tooltip.copy_link": "Копировать ссылку",
        "tooltip.balance": "Ваш текущий баланс",

        // Currency names
        "currency.tmt": "Манат",
        "currency.try": "Турецкая лира",
        "currency.rub": "Российский рубль",
        "currency.usd": "Доллар США",
        "currency.eur": "Евро",

        // Popup messages
        "popupTitle": "Конкурс в Instagram! 🎊",
        "popupDescription": "🎁 Приз в 2000 манат ждёт победителей — не упусти шанс!",
        "details": "Подробнее",

        //FAQ
        "faq_title": "Часто задаваемые вопросы",
        "faq_search_placeholder": "Поиск по вопросам...",
        "faq_search_button": "Найти",
        "all": "Все",
        "faq_payments": "Платежи",
        "faq_security": "Безопасность",
        "faq_account": "Аккаунт",
        "faq_q1": "Как пополнить TMCELL?",
        "faq_a1": "Вы можете пополнить баланс через раздел «TMCELL» в главной странице. Формат номера для пополнения должен быть в международном формате (+993 xx xxxxxx). Для пополнения доступны банковские карты и электронные кошельки.",
        "faq_q2": "Как пополнить WiFi?",
        "faq_a2": "Вы можете пополнить баланс через разделы «Türkmen Telecom» и «AŞTU» в зависимости от вашего оператора. Оператор «AŞTU» работает только в городе Ашхабад. Если ваш домашний телефон из регионов, то «Türkmen Telecom». Формат номера для пополнения должен быть в международном формате (+993 xxx xxxxx). Код вашего города уточните в ближайшем офисе телекома в вашем городе. Для пополнения доступны банковские карты и электронные кошельки.",
        "faq_q3": "Как зарабатывать деньги с вами?",
        "faq_a3": 'Наша реферальная система помогает зарабатывать, приглашая других пользователей. Чтобы начать зарабатывать, зарегистрируйтесь на сайте — в разделе «Реферальная система» будет ваша ссылка. Передайте её другим пользователям, и при регистрации они могут указать ваш ник или использовать вашу реферальную ссылку. За каждого приглашённого пользователя вы получите {bonus_ref} манат, а приглашённый пользователь также получит {bonus_topup} манат. Подробнее читайте на нашем Telegram-канале <a href="https://t.me/{TELEGRAM_CHANNEL}">{TELEGRAM_CHANNEL}</a>',
        "faq_q4": "За какое время переводятся деньги?",
        "faq_a4": "Обычно пополнение происходит моментально. В редких случаях требуется ручная обработка. В вашем профиле отображаются статусы переводов.",
        "faq_q5": "Можно ли получить видеоинструкцию, если у меня не получается перевести?",
        "faq_a5": "Да, у нас есть Telegram-канал <a href=\"https://t.me/{TELEGRAM_CHANNEL}\">{TELEGRAM_CHANNEL}</a>, где мы публикуем новые инструкции и материалы.",
        "faq_q6": "Видео инструкция",

        "choose_payment_type": "Выберите способ оплаты",
        "email_placeholder": "Введите вашу электронную почту",
        "sbp": "СБП",
        "mir_card": "Карта МИР",
        "email_error": "Введите корректный адрес электронной почты",
        "please_select_region": "Пожалуйста, выберите регион",
        "region": "Ваш регион",
        "region_select": "выберите регион"
    },

    en: {
        // Navigation
        "about": "About Us",
        "contacts": "Contacts",
        "services": "Services",
        "replenish": "Balance Top-Up",
        "information": "Information",
        "login": "Login",
        "register": "Sign Up",
        "profile": "Profile",
        "logout": "Logout",

        // Operators
        "operators.names.1": "TMCELL",
        "operators.names.2": "Turkmen Telecom",
        "operators.names.3": "ASHTU",
        "operators.names.4": "Callola",
        "operators.names.5": "Belet Film",
        "operators.names.6": "Wi-Fi",

        // General
        "pages.operators.title": "Select Service",
        "badges.new": "New",
        "loading.services": "Services are loading...",
        "replenish_btn": "Pay",
        "phone_error": "Incorrect phone number",
        "minimum_pay": "Minimum required",
        "agreement_text": "I agree to the <a href=\"/pages/oferta.html?v=1.0.4\" target=\"_blank\">Terms of Service</a> and <a href=\"/pages/privacy.html?v=1.0.4\" target=\"_blank\">Privacy Policy</a>",

        // Payment
        "payment_success": "Payment completed successfully!",
        "pay_from_balance_btn": "Pay from balance",
        "return_home": "Return to home",
        "payment_failed": "Payment failed",
        "try_again": "Try again",
        "thank_you": "Thank you for your payment. Your order is being processed.",
        "order_number": "Order number:",
        "amount": "Amount:",
        "currency": "RUB",
        "email_notification": "Payment notification has been sent to your email.",

        // Payment page specific keys
        "pay.button_pay": "Pay",
        "pay.button_pay_remaining": "Pay",
        "pay.button_login": "Login and pay",
        "pay.terms_service": "Terms of Service",
        "pay.privacy_policy": "Privacy Policy",
        "pay.rub_from_balance": "₽ from balance",

        // Amount label (dynamic currency)
        "amount_label": "Amount (TMT):",

        // Payment page specific keys
        "pay.button_pay": "Pay",
        "pay.button_pay_remaining": "Pay",
        "pay.button_login": "Login and pay",
        "pay.terms_service": "Terms of Service",
        "pay.privacy_policy": "Privacy Policy",
        "pay.rub_from_balance": "₽ from balance",

        // Amount label (dynamic currency)
        "amount_label": "Amount (TMT):",

        // Register
        "register.title": "Sign Up",
        "register.subtitle": "Create your account and enjoy the benefits",
        "register.referral_bonus": "🎉 Bonus!",
        "register.referral_text": "You were invited by {referrer}. After registration, you both get +{bonus} TMT bonus!",
        "register.name_label": "Your full name",
        "register.name_placeholder": "Enter your first and last name",
        "register.phone_label": "Your phone number",
        "register.phone_placeholder": "Number starting with +7 or +993",
        "register.phone_note": "Example: +7xxxxxxxxxx or +993xxxxxxxx",
        "register.password_label": "Password",
        "register.password_placeholder": "Minimum {min} characters",
        "register.password_note": "Minimum {min} characters, letters or numbers",
        "register.referral_label": "Referral code (optional)",
        "register.referral_placeholder": "Friend's nickname",
        "register.referral_note": "If you have a valid referral code, you both get +{bonus} TMT bonus!",
        "register.submit_btn": "Sign Up",
        "register.have_account": "Already have an account?",
        "register.login_link": "Sign In",

        // Login
        "login.title": "Login",
        "login.subtitle": "Sign in to your account",
        "login.phone_label": "Your phone number",
        "login.phone_placeholder": "Number starting with +7 or +993",
        "login.phone_note": "Use the phone number you registered with",
        "login.password_label": "Password",
        "login.password_placeholder": "Enter your password",
        "login.submit_btn": "Sign In",
        "login.forgot_password": "Forgot your password?",
        "login.or": "or",
        "login.no_account": "Don't have an account?",
        "login.register_link": "Sign Up",
        "login.phone_error": "Phone number format is incorrect",
        "login.password_required": "Password is required",
        "error.user_not_found": "User not found",
        "error.invalid_password": "Invalid password",

        // Forgot Password
        "forgot.title": "Password Reset",
        "forgot.subtitle": "Enter your phone number, we'll send you a reset code",
        "forgot.phone_label": "Your phone number",
        "forgot.phone_placeholder": "The number you registered with",
        "forgot.phone_note": "Enter the phone number you used to create your account",
        "forgot.send_code": "Send reset code",
        "forgot.code_label": "Reset code",
        "forgot.code_placeholder": "Enter the code from SMS",
        "forgot.code_note": "Enter the code shown in the previous step",
        "forgot.new_password_label": "New password",
        "forgot.new_password_placeholder": "Minimum {min} characters",
        "forgot.password_note": "Minimum {min} characters, letters or numbers",
        "forgot.confirm_password_label": "Confirm password",
        "forgot.confirm_password_placeholder": "Repeat the new password",
        "forgot.reset_password": "Reset password",
        "forgot.back_to_login": "← Back to login",
        "forgot.register_instead": "Create new account",

        // Validation
        "validation.name_min": "Name must be at least 2 characters",
        "validation.phone": "Phone number format is incorrect",
        "validation.password_min": "Password must be at least 6 characters",

        // Profile
        "profile.title": "My Profile",
        "profile.phone": "Phone",
        "profile.balance": "TRY (Turkish Lira)",
        "profile.yes": "Yes",
        "profile.no": "No",
        "profile.first_topup_badge": "🎁 Make your first payment and get {bonus_topup} manats!",

        // Payment page
        "phone_label_own": "Your phone number:",
        "phone_placeholder_own": "+7",
        "phone_label_to_pay": "Recipient phone number:",
        "phone_home_label_to_pay": "Recipient home phone number:",
        "phone_placeholder": "+993",
        "amount_placeholder": "Enter amount",

        // Authentication prompt
        "auth_prompt.title": "🎯 Log in and get additional features!",
        "auth_prompt.subtitle": "After logging in:",
        "auth_prompt.feature_1": "✅ Pay with your balance",
        "auth_prompt.feature_2": "🎁 Referral bonus (+{bonus} TMT for each friend)",
        "auth_prompt.feature_3": "📊 Payment history",
        "auth_prompt.feature_4": "⚡ Quick payments (data saving)",
        "auth_prompt.login_btn": "Log In",
        "auth_prompt.register_btn": "Sign Up",
        "auth_prompt.optional": "💡 After logging in, you can pay with balance and get bonuses",
        "auth_prompt.login_link": "Log In",

        // Payment methods
        "payment.method_selection": "Select payment method:",
        "payment.method_balance": "Pay with balance",
        "payment.method_card": "Pay with card",
        "payment.method_mixed": "Mixed payment",
        "payment.balance_available": "Available balance: {amount}",
        "payment.balance_insufficient": "Insufficient balance. {link}Top up balance{/link}",
        "payment.card_description": "Visa, MasterCard, RUB, USD, TRY",
        "payment.mixed_description": "Balance + card",
        "amount_label_currency": "Amount ({currency}):",

        // Mixed payment buttons
        "payment.btn_full_card": "Pay ({amount})",
        "payment.btn_full_balance": "Pay with balance ({amount})",
        "payment.btn_mixed": "Pay {card_amount} + from balance {balance_amount}",
        "payment.mixed_breakdown": "Card: {card_amount} + Balance: {balance_amount}",
        "payment.choose_amount": "Choose amount",
        "payment.card_payment": "Card payment",
        "payment.balance_payment": "Balance payment",

        // Top-up page
        "topup.title": "Top up balance",
        "topup.current_balance": "Your current balance: {amount}",
        "topup.coming_soon": "This page is under development...",
        "topup.back_to_profile": "← Back to profile",

        // Verify login page
        "verify_login.title": "Login Error",
        "verify_login.token_not_found": "Login token not found. Check your connection.",
        "verify_login.token_invalid": "Login token is invalid or expired. Please try again.",
        "verify_login.system_error": "A system error occurred. Contact the administrator.",
        "verify_login.home_button": "Home",

        // Static pages
        "static.privacy_title": "Privacy Policy",
        "static.payment_methods_title": "Payment Methods",
        "static.oferta_title": "Terms of Service",

        // Payment processing errors
        "payment_errors.field_missing": "Required field missing: {field}",
        "payment_errors.agreement_required": "You must accept the terms and conditions",
        "payment_errors.minimum_amount": "Minimum amount is 1 TMT",
        "payment_errors.login_required_balance": "You must log in to pay with balance",
        "payment_errors.user_not_found": "User not found",
        "payment_errors.insufficient_balance": "Insufficient balance",
        "payment_errors.login_required_mixed": "You must log in for mixed payment",
        "payment_errors.invalid_mixed_amounts": "Invalid amounts for mixed payment",
        "payment_errors.mixed_sum_mismatch": "Sum of parts does not match total amount",
        "payment_errors.insufficient_mixed_balance": "Insufficient balance for mixed payment",
        "payment_errors.balance_deduction_failed": "Failed to deduct funds from balance",
        "payment_errors.transaction_creation_failed": "Failed to create transaction",
        "payment_errors.payment_processing_failed": "Payment processing error: {error}",
        "payment_errors.mixed_payment_failed": "Mixed payment processing error: {error}",

        // Validation errors
        "validation.phone_invalid": "Invalid phone number!",
        "validation.phone_own_invalid": "Invalid your phone number!",
        "validation.amount_required": "Amount is required",
        "validation.amount_min": "Minimum amount {min} TMT",
        "validation.amount_max": "Maximum amount {max} TMT",
        "validation.phone_required": "Phone number is required",
        "validation.phone_format": "Enter 8 digits starting with +993",
        "validation.phone_own_required": "Your phone number is required",
        "validation.phone_own_format": "Enter 10 digits starting with +7",
        "validation.form_error": "Form validation error",

        // Exchange rate errors
        "exchange.api_error": "Exchange rate error: {error}",
        "exchange.connection_error": "Exchange rate error: {error}",
        "exchange.unknown_error": "Unknown error",

        // General messages
        "messages.saved_data_load_failed": "Could not load saved form data",
        "messages.link_copied": "Referral link copied!",
        "messages.clear_form_confirm": "Do you want to clear the form?",
        "messages.loading": "Loading...",
        "messages.processing": "Processing...",
        "messages.success": "Success!",
        "messages.error": "Error!",

        // Success messages
        "success.correct_amount": "✓ Correct amount",
        "success.correct_phone": "✓ Correct phone number",
        "success.nickname_updated": "Nickname successfully updated!",
        "success.copied": "✓ Copied",

        // Amount validation messages
        "validation.amount_too_low": "❌ Amount too low. Minimum: {rub} rubles ({tmt} TMT)",
        "validation.amount_valid": "✅ Amount is valid",
        "validation.amount_invalid": "Invalid amount",
        "validation.minimum_amount_required": "Minimum amount {rub} rubles ({tmt} TMT) required",
        "validation.minimum_balance_required": "Minimum 20 TMT balance required",
        "validation.insufficient_balance": "Insufficient balance for this amount",

        // Copy actions
        "actions.copy_link": "Copy link",
        "actions.link_copied": "Link copied!",

        // Balance messages
        "balance.insufficient": "Insufficient balance for this amount",
        "balance.insufficient_mixed": "Insufficient balance for mixed payment",

        // Phone Verification Messages
        "verification.title": "Verify Phone Number",
        "verification.subtitle": "We will call you, enter the call code",
        "verification.enter_code": "Enter 4-digit code",
        "verification.code_placeholder": "0000",
        "verification.verify_button": "Verify",
        "verification.resend_button": "Resend",
        "verification.countdown": "Wait to resend: {seconds}s",
        "verification.code_sent": "Verification code sent",
        "verification.invalid_code": "Invalid code. Try again",
        "verification.expired_code": "Code expired. Resend",
        "verification.too_many_attempts": "Too many attempts. Register again",
        "verification.call_incoming": "You are receiving a call... Write down the call code",
        "verification.processing": "Verifying...",
        "verification.success": "Phone number verified!",
        "verification.failed": "Verification failed. Try again",

        // Verification Error Messages
        "error.phone_not_verified": "Please verify your phone number",
        "error.phone_exists": "This phone number is already in use",
        "error.verification_expired": "Verification expired",
        "error.verification_failed": "Verification failed",
        "error.nickname_not_exists": "Referrer not found. Please check the nickname or leave empty",
        "error.too_many_requests": "Too many requests. Please try again later.",

        // Additional Verification Messages
        "verify_title": "📞 Verify Phone Number",
        "verify_instruction": "Calling you now. Listen for the code in the call.",
        "verify_button": "✔ Verify",
        "resend_button": "🔁 Resend",
        "back_register": "← Back to registration",
        "pin_placeholder": "____",
        "pin_required": "Enter 4-digit code",
        "verify_success": "Code correct! Redirecting...",
        "verify_failed": "Invalid code",
        "code_resent": "New code sent",
        "resend_failed": "Code not sent",
        "network_error": "System error",
        "can_resend": "Can resend code now",
        "loading": "Verifying...",
        "common.loading": "Please wait...",
        "try_again_text": "Please try again",

        // Profile Page Components
        "profile.page_title": "My Account",
        "profile.nickname": "Nickname",
        "profile.member_since": "Member since",
        "profile.account_management": "Account Management",
        "profile.current_nickname": "Current nickname",
        "profile.change_nickname": "Change nickname (only once)",
        "profile.update": "Update",
        "profile.nickname_changed": "Nickname has already been changed. Cannot change again.",
        "profile.referral_system": "Referral System",
        "profile.invited_people": "Invited people",
        "profile.people": "people",
        "profile.earned_bonus": "Earned bonus",
        "profile.invited_by": "Invited by",
        "profile.referral_link": "Your referral link:",
        "profile.copy": "Copy",
        "profile.referral_link_copy_text": "📲 Pay for TMCELL and WiFi instantly from abroad through the website! \n💳 Payments by bank card 24/7. \n🎁 Sign up and get a {bonus_topup} manat bonus on your first payment! My link: {reflink}",
        "profile.referral_info": "Share this link with your friends. When they register, you’ll receive {bonus_ref} manats, and they’ll get {bonus_topup} manats!",
        "profile.balance_operations": "Balance Operations",
        "profile.current_balance": "Current balance",
        "profile.rub_equivalent": "In RUB",
        "profile.try_equivalent": "In Turkish Lira",
        "profile.make_payment": "Make Payment",
        "profile.support": "Support",
        "profile.logout_confirm": "Do you want to log out?",
        "profile.logout_button": "Logout",
        "profile.balance_label": "TMT (Manat)",
        "profile.no_payments": "No payments yet.",
        "profile.first_payment": "Make your first payment",
        "profile.payment_id": "Payment ID",
        "profile.recipient_phone": "Recipient Phone",
        "profile.amount": "Amount",
        "profile.currency": "Currency",
        "profile.status": "Status",
        "profile.date": "Date",
        "profile.status_paid": "✅ Paid",
        "profile.status_pending": "⏳ Pending",
        "profile.status_failed": "❌ Failed",
        "profile.status_processing": "🚀 Processing",
        "profile.status_refunded": "🔄 Refunded",

        // Profile Payment History
        "profile.payment_history": "Payment History",
        "profile.payment_history.empty": "You haven't made any payments yet",
        "profile.payment_history.date": "Date",
        "profile.payment_history.type": "Type",
        "profile.payment_history.amount": "Amount",
        "profile.payment_history.status": "Status",
        "profile.payment_history.recipient": "Recipient",
        "profile.payment_history.status.completed": "Completed",
        "profile.payment_history.status.pending": "Pending",
        "profile.payment_history.status.failed": "Failed",

        // Placeholder texts
        "placeholder.enter_nickname": "Enter nickname",

        // Tooltip texts
        "tooltip.copy_link": "Copy link",
        "tooltip.balance": "Your current balance",

        // Currency names
        "currency.tmt": "Manat",
        "currency.try": "Turkish Lira",
        "currency.rub": "Russian Ruble",
        "currency.usd": "US Dollar",
        "currency.eur": "Euro",
        "currency.try": "Turkish Lira",

        // Popup messages
        "popupTitle": "Contest on Instagram! 🎊",
        "popupDescription": "🎁 A 2000 MANAT prize is waiting for the winners — don’t miss your chance!",
        "details": "Details",

        //FAQ
        "faq_title": "Frequently Asked Questions",
        "faq_search_placeholder": "Search questions...",
        "faq_search_button": "Search",
        "all": "All",
        "faq_payments": "Payments",
        "faq_security": "Security",
        "faq_account": "Account",
        "faq_q1": "How to top up TMCELL?",
        "faq_a1": "You can top up your balance through the «TMCELL» section on the main page. The number to be topped up must be in international format (+993 xx xxxxxx). Bank cards and e-wallets are available for top-up.",
        "faq_q2": "How to top up WiFi?",
        "faq_a2": "You can top up your balance through the «Türkmen Telecom» and «AŞTU» sections depending on your operator. The «AŞTU» operator works only in Ashgabat city. If your home phone is from the regions, use «Türkmen Telecom». The number to be topped up must be in international format (+993 xxx xxxxx). Check the code of your city at the nearest telecom office in your city. Bank cards and e-wallets are available for top-up.",
        "faq_q3": "How to earn money with you?",
        "faq_a3": 'Our referral system helps you earn money by inviting other users. To start earning, create an account on the website — in the "Referral System" section you will find your link. Share it with others, and during registration they can enter your nickname or use your referral link. For each invited user you will receive {bonus_ref} manats, and the invited user will also get {bonus_topup} manats. Learn more on our Telegram channel <a href="https://t.me/{TELEGRAM_CHANNEL}">{TELEGRAM_CHANNEL}</a>',
        "faq_q4": "How long does the money transfer take?",
        "faq_a4": "Top-up is usually instant. In rare cases, manual processing is required. The status of transfers is displayed in your profile.",
        "faq_q5": "Can I get a video tutorial if I can't transfer?",
        "faq_a5": "Yes, we have a Telegram channel <a href=\"https://t.me/{TELEGRAM_CHANNEL}\">{TELEGRAM_CHANNEL}</a> where we publish new instructions and materials.",
        "faq_q6": "video instruction",

        "choose_payment_type": "Choose a payment method",
        "email_placeholder": "Enter your email",
        "sbp": "SBP",
        "mir_card": "MIR card",
        "email_error": "Please enter a valid email address",
        "please_select_region": "Please select a region",
        "region": "Your region",
        "region_select": "select a region"
    },

    tr: {
        // Navigation
        "about": "Şirket",
        "contacts": "İletişim",
        "services": "Hizmetler",
        "replenish": "Bakiye Yükle",
        "information": "Bilgi",
        "login": "Giriş",
        "register": "Kayıt Ol",
        "profile": "Profil",
        "logout": "Çıkış",

        // Operators
        "operators.names.1": "TMCELL",
        "operators.names.2": "Türkmen Telecom",
        "operators.names.3": "AŞTU",
        "operators.names.4": "Callola",
        "operators.names.5": "Belet Film",
        "operators.names.6": "Wi-Fi",

        // General
        "pages.operators.title": "Hizmet Seçin",
        "badges.new": "Yeni",
        "loading.services": "Hizmetler yükleniyor...",
        "replenish_btn": "Yükle",
        "phone_error": "Geçersiz telefon numarası",
        "minimum_pay": "Belirlenen limitten az olmamalı",

        // Payment
        "payment_success": "Ödeme başarıyla tamamlandı!",
        "return_home": "Ana sayfaya dön",
        "payment_failed": "Ödeme başarısız",
        "try_again": "Tekrar dene",

        // Payment page specific keys
        "pay.button_pay": "Öde",
        "pay_from_balance_btn": "Bakiyeden öde",
        "pay.button_pay_remaining": "Öde",
        "pay.button_login": "Giriş yap ve öde",
        "pay.terms_service": "Hizmet Şartları",
        "pay.privacy_policy": "Gizlilik Politikası",
        "pay.rub_from_balance": "₽ bakiyeden",
        "thank_you": "Ödemeniz için teşekkürler. Siparişiniz işleniyor.",
        "order_number": "Sipariş numarası:",
        "amount": "Tutar:",
        "currency": "RUB",
        "email_notification": "Ödeme bildirimi e-posta adresinize gönderildi.",

        // Agreement text
        "agreement_text": "<a href=\"/pages/oferta.html?v=1.0.4\" target=\"_blank\">Hizmet Şartları</a>'nı ve <a href=\"/pages/privacy.html?v=1.0.4\" target=\"_blank\">Gizlilik Politikası</a>'nı kabul ediyorum",

        // Amount label (dynamic currency)
        "amount_label": "Miktar (TMT):",

        // Register
        "register.title": "Kayıt Ol",
        "register.subtitle": "Hesabınızı oluşturun ve avantajlardan yararlanın",
        "register.referral_bonus": "🎉 Bonus!",
        "register.referral_text": "Sizi {referrer} davet etti. Kayıt olduktan sonra ikimize de +{bonus} TMT bonus!",
        "register.name_label": "Tam adınız",
        "register.name_placeholder": "Adınızı ve soyadınızı girin",
        "register.phone_label": "Telefon numaranız",
        "register.phone_placeholder": "+7 veya +993 ile başlayan numara",
        "register.phone_note": "Örnek: +7xxxxxxxxxx veya +993xxxxxxxx",
        "register.password_label": "Şifre",
        "register.password_placeholder": "En az {min} karakter",
        "register.password_note": "En az {min} karakter, harf veya rakam olmalı",
        "register.referral_label": "Davet kodu (zorunlu değil)",
        "register.referral_placeholder": "Arkadaşınızın kullanıcı adı",
        "register.referral_note": "Doğrudan davet kodu verdiyseniz, ikimize de +{bonus} TMT bonus!",
        "register.submit_btn": "Kayıt Ol",
        "register.have_account": "Zaten hesabınız var mı?",
        "register.login_link": "Giriş yapın",

        // Login
        "login.title": "Giriş",
        "login.subtitle": "Hesabınıza giriş yapın",
        "login.phone_label": "Telefon numaranız",
        "login.phone_placeholder": "+7 veya +993 ile başlayan numara",
        "login.phone_note": "Hesap oluşturduğunuzdaki telefon numarasını kullanın",
        "login.password_label": "Şifre",
        "login.password_placeholder": "Şifrenizi girin",
        "login.submit_btn": "Giriş Yap",
        "login.forgot_password": "Şifremi unuttum",
        "login.or": "veya",
        "login.no_account": "Hesabınız yok mu?",
        "login.register_link": "Kayıt olun",
        "login.phone_error": "Telefon numarası doğru formatta değil",
        "login.password_required": "Şifre zorunlu",
        "error.user_not_found": "Kullanıcı bulunamadı",
        "error.invalid_password": "Geçersiz şifre",

        // Forgot Password
        "forgot.title": "Şifre Sıfırlama",
        "forgot.subtitle": "Telefon numaranızı girin, size sıfırlama kodu gönderelim",
        "forgot.phone_label": "Telefon numaranız",
        "forgot.phone_placeholder": "Hesap oluşturduğunuzdaki telefon numarası",
        "forgot.phone_note": "Hesap oluşturduğunuzdaki telefon numarasını girin",
        "forgot.send_code": "Sıfırlama kodu gönder",
        "forgot.code_label": "Sıfırlama kodu",
        "forgot.code_placeholder": "SMS'te gelen kodu girin",
        "forgot.code_note": "Önceki adımda görünen kodu girin",
        "forgot.new_password_label": "Yeni şifre",
        "forgot.new_password_placeholder": "En az {min} karakter",
        "forgot.password_note": "En az {min} karakter, harf veya rakam olmalı",
        "forgot.confirm_password_label": "Şifreyi onaylayın",
        "forgot.confirm_password_placeholder": "Yeni şifreyi tekrarlayın",
        "forgot.reset_password": "Şifreyi sıfırla",
        "forgot.back_to_login": "← Giriş sayfasına dön",
        "forgot.register_instead": "Yeni hesap oluştur",

        // Validation
        "validation.name_min": "Adınız en az 2 karakter olmalı",
        "validation.phone": "Telefon numarası doğru formatta değil",
        "validation.password_min": "Şifre en az 6 karakter olmalı",

        // Profile
        "profile.title": "Hesabım",
        "profile.phone": "Telefon",
        "profile.balance": "TMT (Manat)",
        "profile.yes": "Evet",
        "profile.no": "Hayır",

        // Payment page
        "phone_label_own": "Kendi Telefon Numaranız:",
        "phone_placeholder_own": "+7",
        "phone_label_to_pay": "Ödeme yapılacak telefon numarası:",
        "phone_placeholder": "+993",
        "amount_label": "Miktar (TMT):",
        "amount_placeholder": "Miktarı girin",

        // Authentication prompt
        "auth_prompt.title": "🎯 Giriş yapın ve ek avantajlar elde edin!",
        "auth_prompt.subtitle": "Giriş yaptıktan sonra:",
        "auth_prompt.feature_1": "✅ Kendi bakiyenizle ödeme",
        "auth_prompt.feature_2": "🎁 Davet bonusu (her arkadaş için +{bonus} TMT)",
        "auth_prompt.feature_3": "📊 Ödeme geçmişi",
        "auth_prompt.feature_4": "⚡ Hızlı ödeme (bilgileri hatırlama)",
        "auth_prompt.login_btn": "Giriş Yap",
        "auth_prompt.register_btn": "Kayıt Ol",
        "auth_prompt.optional": "💡 Giriş yaptıktan sonra bakiyenizle ödeme yapabilir ve bonus alabilirsiniz",
        "auth_prompt.login_link": "Giriş Yap",

        // Payment methods
        "payment.method_selection": "Ödeme yöntemini seçin:",
        "payment.method_balance": "Bakiyeden öde",
        "payment.method_card": "Kartla öde",
        "payment.method_mixed": "Karma ödeme",
        "payment.balance_available": "Mevcut bakiye: {amount}",
        "payment.balance_insufficient": "Bakiyeniz yeterli değil. {link}Bakiyeyi artırın{/link}",
        "payment.card_description": "Visa, MasterCard, RUB, USD, TRY",
        "payment.mixed_description": "Bakiye + kart",
        "amount_label_currency": "Miktar ({currency}):",

        // Mixed payment buttons
        "payment.btn_full_card": "Öde ({amount})",
        "payment.btn_full_balance": "Bakiyeden öde ({amount})",
        "payment.btn_mixed": "Karttan {card_amount} + bakiyeden {balance_amount} öde",
        "payment.mixed_breakdown": "Kart: {card_amount} + Bakiye: {balance_amount}",
        "payment.choose_amount": "Miktarı seçin",
        "payment.card_payment": "Kart ödemesi",
        "payment.balance_payment": "Bakiye ödemesi",

        // Top-up page
        "topup.title": "Bakiye Artırma",
        "topup.current_balance": "Mevcut bakiyeniz: {amount}",
        "topup.coming_soon": "Bu sayfa tam olarak çalışıyor...",
        "topup.back_to_profile": "← Hesaba dön",

        // Verify login page
        "verify_login.title": "Giriş Hatası",
        "verify_login.token_not_found": "Giriş için token bulunamadı. Bağlantınızı kontrol edin.",
        "verify_login.token_invalid": "Giriş tokeni yanlış veya süresi dolmuş. Tekrar onaylamayı rica ediyoruz.",
        "verify_login.system_error": "Sistem hatası oluştu. Yöneticiye başvurun.",
        "verify_login.home_button": "Ana Sayfa",

        // Static pages
        "static.privacy_title": "Gizlilik Politikası",
        "static.payment_methods_title": "Ödeme Yöntemleri",
        "static.oferta_title": "Sözleşme-teklif",

        // Payment processing errors
        "payment_errors.field_missing": "Zorunlu alan eksik: {field}",
        "payment_errors.agreement_required": "Şartları kabul etmelisiniz",
        "payment_errors.minimum_amount": "Minimum miktar 1 TMT",
        "payment_errors.login_required_balance": "Bakiyeden ödeme için giriş yapmalısınız",
        "payment_errors.user_not_found": "Kullanıcı bulunamadı",
        "payment_errors.insufficient_balance": "Bakiyede yeterli para yok",
        "payment_errors.login_required_mixed": "Karma ödeme için giriş yapmalısınız",
        "payment_errors.invalid_mixed_amounts": "Karma ödeme için yanlış miktarlar",
        "payment_errors.mixed_sum_mismatch": "Parçaların toplamı genel miktara uymuyor",
        "payment_errors.insufficient_mixed_balance": "Karma ödeme için bakiyede yeterli para yok",
        "payment_errors.balance_deduction_failed": "Bakiyeden para çekilemedi",
        "payment_errors.transaction_creation_failed": "İşlem oluşturulamadı",
        "payment_errors.payment_processing_failed": "Ödeme işlenirken hata: {error}",
        "payment_errors.mixed_payment_failed": "Karma ödeme işlenirken hata: {error}",

        // Validation errors
        "validation.phone_invalid": "Geçersiz telefon numarası!",
        "validation.phone_own_invalid": "Kendi telefon numaranız yanlış!",
        "validation.amount_required": "Miktar zorunlu",
        "validation.amount_min": "Minimum miktar {min} TMT",
        "validation.amount_max": "Maksimum miktar {max} TMT",
        "validation.phone_required": "Telefon numarası zorunlu",
        "validation.phone_format": "+993 ile başlayan 8 rakam girin",
        "validation.phone_own_required": "Kendi telefon numaranız zorunlu",
        "validation.phone_own_format": "+7 ile başlayan 10 rakam girin",
        "validation.form_error": "Formu doldururken hata var",

        // Exchange rate errors
        "exchange.api_error": "Kur alınamadı: {error}",
        "exchange.connection_error": "Kur alınamadı: {error}",
        "exchange.unknown_error": "Bilinmeyen hata",

        // General messages
        "messages.saved_data_load_failed": "Kaydedilen veri yüklenemedi",
        "messages.link_copied": "Davet linki kopyalandı!",
        "messages.clear_form_confirm": "Formu temizlemek istiyor musunuz?",
        "messages.loading": "Yükleniyor...",
        "messages.processing": "İşleniyor...",
        "messages.success": "Başarılı!",
        "messages.error": "Hata!",

        // Success messages
        "success.correct_amount": "✓ Doğru miktar",
        "success.correct_phone": "✓ Doğru telefon numarası",
        "success.nickname_updated": "Nickname başarıyla güncellendi!",
        "success.copied": "✓ Kopyalandı",
        "success.nickname_updated": "Nickname üstünlikli täzelendi!",

        // Amount validation messages
        "validation.amount_too_low": "❌ Tutar çok düşük. Minimum: {rub} ruble ({tmt} TMT)",
        "validation.amount_valid": "✅ Tutar doğru",
        "validation.amount_invalid": "Geçersiz miktar",
        "validation.minimum_amount_required": "Minimum tutar {rub} ruble ({tmt} TMT) gerekli",
        "validation.minimum_balance_required": "Minimum 20 TMT bakiye gerekli",
        "validation.insufficient_balance": "Bu tutar için yeterli bakiye yok",

        // Copy actions
        "actions.copy_link": "Linki kopyala",
        "actions.link_copied": "Link kopyalandı!",

        // Balance messages
        "balance.insufficient": "Bakiyeniz bu miktar için yeterli değil",
        "balance.insufficient_mixed": "Karma ödeme için yeterli bakiye yok",

        // Phone Verification Messages
        "verification.title": "Telefon numarasını onaylayın",
        "verification.subtitle": "Size arayacağız, arama kodunu girin",
        "verification.enter_code": "4 haneli kodu girin",
        "verification.code_placeholder": "0000",
        "verification.verify_button": "Onayla",
        "verification.resend_button": "Tekrar gönder",
        "verification.countdown": "Tekrar göndermek için bekleyin: {seconds}s",
        "verification.code_sent": "Onay kodu gönderildi",
        "verification.invalid_code": "Yanlış kod. Tekrar deneyin",
        "verification.expired_code": "Kodun süresi doldu. Tekrar gönderin",
        "verification.too_many_attempts": "Çok fazla deneme yapıldı. Tekrar kayıt olun",
        "verification.call_incoming": "Size arama geliyor... Arama kodunu yazın",
        "verification.processing": "Onaylanıyor...",
        "verification.success": "Telefon numarası onaylandı!",
        "verification.failed": "Onay başarısız. Tekrar deneyin",

        // Verification Error Messages
        "error.phone_not_verified": "Telefon numaranızı onaylayın",
        "error.phone_exists": "Bu telefon numarası zaten kullanılıyor",
        "error.verification_expired": "Onay süresi doldu",
        "error.verification_failed": "Onay başarısız",
        "error.nickname_not_exists": "Davetçi bulunamadı. Lütfen kullanıcı adını kontrol edin veya boş bırakın",
        "error.too_many_requests": "Çok fazla istek gönderildi. Lütfen daha sonra tekrar deneyin.",

        // Additional Verification Messages
        "verify_title": "📞 Telefon numarasını onayla",
        "verify_instruction": "Size arıyoruz. Aramadaki kodu dinleyin.",
        "verify_button": "✔ Onayla",
        "resend_button": "🔁 Tekrar gönder",
        "back_register": "← Kayıt olmaya dön",
        "pin_placeholder": "____",
        "pin_required": "4 haneli kod girin",
        "verify_success": "Kod doğru! Yönlendiriliyor...",
        "verify_failed": "Kod yanlış",
        "code_resent": "Yeni kod gönderildi",
        "resend_failed": "Kod gönderilemedi",
        "network_error": "Sistem hatası",
        "can_resend": "Tekrar kod gönderebilirsiniz",
        "loading": "Kontrol ediliyor...",
        "common.loading": "Bekleyin...",
        "try_again_text": "Tekrar deneyin",

        // Profile Page Components
        "profile.page_title": "Hesabım",
        "profile.nickname": "Kullanıcı Adı",
        "profile.member_since": "Üye olduğum tarih",
        "profile.account_management": "Hesap Yönetimi",
        "profile.current_nickname": "Mevcut kullanıcı adı",
        "profile.change_nickname": "Kullanıcı adını değiştir (sadece bir kez)",
        "profile.update": "Güncelle",
        "profile.nickname_changed": "Kullanıcı adı daha önce değiştirildi. Tekrar değiştirilemez.",
        "profile.referral_system": "Davet Sistemi",
        "profile.invited_people": "Davet edilen kişiler",
        "profile.people": "kişi",
        "profile.earned_bonus": "Kazanılan bonus",
        "profile.invited_by": "Sizi davet eden",
        "profile.referral_link": "Davet linkiniz:",
        "profile.copy": "Kopyala",
        "profile.referral_info": "Bu linki arkadaşlarınıza gönderin. Kayıt olduklarında ikimize de +{BONUS} TMT bonus!",
        "profile.balance_operations": "Bakiye İşlemleri",
        "profile.current_balance": "Mevcut bakiye",
        "profile.rub_equivalent": "RUB cinsinden",
        "profile.try_equivalent": "TRY cinsinden",
        "profile.make_payment": "Ödeme yap",
        "profile.support": "Destek",
        "profile.logout_confirm": "Hesaptan çıkmak istiyor musunuz?",
        "profile.logout_button": "Çıkış",
        "profile.balance_label": "TMT (Manat)",
        "profile.no_payments": "Henüz ödeme yok.",
        "profile.first_payment": "İlk ödemenizi yapın",
        "profile.payment_id": "Ödeme ID",
        "profile.recipient_phone": "Alıcı Telefon",
        "profile.amount": "Miktar",
        "profile.currency": "Para Birimi",
        "profile.status": "Durum",
        "profile.date": "Tarih",
        "profile.status_paid": "✅ Ödendi",
        "profile.status_pending": "⏳ Bekliyor",
        "profile.status_failed": "❌ Başarısız",
        "profile.status_processing": "🚀 İşleniyor",
        "profile.status_refunded": "🔄 İade Edildi",

        // Profile Payment History
        "profile.payment_history": "Ödeme Geçmişi",
        "profile.payment_history.empty": "Henüz ödeme yapmadınız",
        "profile.payment_history.date": "Tarihi",
        "profile.payment_history.type": "Türü",
        "profile.payment_history.amount": "Miktarı",
        "profile.payment_history.status": "Durumu",
        "profile.payment_history.recipient": "Alıcı",
        "profile.payment_history.status.completed": "Tamamlandı",
        "profile.payment_history.status.pending": "Bekliyor",
        "profile.payment_history.status.failed": "Başarısız",

        // Placeholder texts
        "placeholder.enter_nickname": "Kullanıcı adı girin",

        // Tooltip texts
        "tooltip.copy_link": "Linki kopyala",
        "tooltip.balance": "Mevcut bakiyeniz",

        // Currency names
        "currency.try": "Türk Lirası",
        "currency.rub": "Rus Rublesi",
        "currency.usd": "Amerikan Doları",
        "currency.eur": "Euro",

        // Popup messages
        "popupTitle": "Instagram’da yarışma! 🎊",
        "popupDescription": "🎁 2000 MANAT ödül kazananları bekliyor — fırsatı kaçırma!",
        "details": "Detaylar",

        // FAQ
        "faq_title": "Sık Sorulan Sorular",
        "faq_search_placeholder": "Soruları ara...",
        "faq_search_button": "Ara",
        "all": "Tümü",
        "faq_payments": "Ödemeler",
        "faq_security": "Güvenlik",
        "faq_account": "Hesap",
        "faq_q1": "TMCELL nasıl doldurulur?",
        "faq_a1": "Bakiyenizi ana sayfadaki «TMCELL» bölümünden doldurabilirsiniz. Doldurulacak numara uluslararası formatta olmalıdır (+993 xx xxxxxx). Banka kartları ve elektronik cüzdanlar ile doldurma yapılabilir.",
        "faq_q2": "WiFi nasıl doldurulur?",
        "faq_a2": "Operatörünüze bağlı olarak «Türkmen Telecom» veya «AŞTU» bölümlerinden bakiyenizi doldurabilirsiniz. «AŞTU» operatörü sadece Aşkabat şehrinde çalışmaktadır. Ev telefonunuz bölgelerden ise «Türkmen Telecom» kullanın. Doldurulacak numara uluslararası formatta olmalıdır (+993 xxx xxxxx). Şehir kodunuzu en yakın telekom ofisinden öğrenebilirsiniz. Banka kartları ve elektronik cüzdanlar ile doldurma yapılabilir.",
        "faq_q3": "Sizinle nasıl para kazanılır?",
        "faq_a3": "Referans sistemimiz, başkalarını davet ederek para kazanmanıza yardımcı olur. Kazanmak için web sitesinde kayıt olun, «Referans sistemi» bölümünde kullanıcı adınızı bulacaksınız. Diğer kullanıcılara kayıt sırasında kullanıcı adınızı girerek 5 manat almalarını söyleyebilirsiniz. Veya referans bağlantınızı paylaşabilirsiniz. Davet ettiğiniz her kullanıcı için 5 manat alırsınız.",
        "faq_q4": "Para transferi ne kadar sürer?",
        "faq_a4": "Doldurma genellikle anında gerçekleşir. Nadir durumlarda manuel işlem gerekir. Transferlerin durumu profilinizde görüntülenir.",
        "faq_q5": "Transfer yapamadığımda video talimat alabilir miyim?",
        "faq_a5": "Evet, <a href=\"https://t.me/{TELEGRAM_CHANNEL}\">{TELEGRAM_CHANNEL}</a> Telegram kanalımız var, yeni talimatlar ve materyaller yayınlıyoruz.",

        "choose_payment_type": "Ödeme yöntemini seçin",
        "email_placeholder": "E-postanızı girin",
        "sbp": "SBP",
        "mir_card": "MIR kartı",
        "email_error": "Geçerli bir e-posta adresi girin",
        "region": "Your region",
        "region_select": "select a region"
    }
};

// Enhanced dynamic content update function
function updateDynamicContent() {
    const lang = document.documentElement.lang || 'tk';

    // Update logout confirmation
    const logoutLink = document.querySelector('a[href*="logout=1"]');
    if (logoutLink) {
        logoutLink.onclick = function() {
            const confirmText = translations[lang]?.['profile.logout_confirm'] || 'Hasapdan çykmak isleýärsiňizmi?';
            return confirm(confirmText);
        };
    }



    // Update all elements with data-key attributes
    document.querySelectorAll('[data-key]').forEach(element => {
        const key = element.getAttribute('data-key');
        if (translations[lang] && translations[lang][key]) {
            if (element.tagName === 'INPUT' && element.hasAttribute('placeholder')) {
                element.placeholder = translations[lang][key];
            } else {
                element.innerHTML = parseDynamicContent(translations[lang][key]);
            }
        }
    });

    // Update dynamic content with variables
    //updateDynamicVariableContent(lang);
}

function parseDynamicContent(text) {
    const bonusTopup = 5;
    const bonusRef = 20;
    text = text.replace('{bonus_ref}', bonusRef);
    text = text.replace('{bonus}', bonusTopup);
    text = text.replace('{bonus_topup}', bonusTopup);
    text = text.replace('{TELEGRAM_CHANNEL}', 'pullyru');
    text = text.replace('{TELEGRAM_CHANNEL}', 'pullyru');
    text = text.replace('{TELEGRAM_CHANNEL}', 'pullyru');
    return text;
}

// Update content with variables (for referral info, etc.)
function updateDynamicVariableContent(lang) {

    // Update referral info with bonus amount
    document.querySelectorAll('[data-key="profile.referral_info"]').forEach(element => {
        const bonus = element.getAttribute('data-bonus') || (typeof DEFAULT_REFERRAL_BONUS !== 'undefined' ? DEFAULT_REFERRAL_BONUS : '5');
        const template = translations[lang]?.['profile.referral_info'];
        if (template) {
            element.textContent = template.replace('{BONUS}', bonus);
        }
    });

    // Update auth prompt feature 2 with bonus amount
    document.querySelectorAll('[data-key="auth_prompt.feature_2"]').forEach(element => {
        const bonus = element.getAttribute('data-bonus') || (typeof DEFAULT_REFERRAL_BONUS !== 'undefined' ? DEFAULT_REFERRAL_BONUS : '5');
        const template = translations[lang]?.['auth_prompt.feature_2'];
        if (template) {
            element.textContent = template.replace('{bonus}', bonus);
        }
    });

    // Update register referral text with referrer and bonus
    document.querySelectorAll('[data-key="register.referral_text"]').forEach(element => {
        const referrer = element.getAttribute('data-referrer') || '';
        const bonus = element.getAttribute('data-bonus') || (typeof DEFAULT_REFERRAL_BONUS !== 'undefined' ? DEFAULT_REFERRAL_BONUS : '5');
        const template = translations[lang]?.['register.referral_text'];
        if (template && referrer) {
            element.textContent = template.replace('{referrer}', referrer).replace('{bonus}', bonus);
        }
    });
}

// Profile-specific functions
function copyReferralLink() {
    const referralLink = document.getElementById('referralLink');
    if (referralLink) {
        const textToCopy = referralLink.textContent || referralLink.value;

        // Try modern clipboard API first
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(textToCopy).then(() => {
                showCopySuccess();
            }).catch(() => {
                // Fallback to old method
                fallbackCopy(textToCopy);
            });
        } else {
            // Fallback for older browsers
            fallbackCopy(textToCopy);
        }
    }
}

function fallbackCopy(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.opacity = '0';
    document.body.appendChild(textArea);
    textArea.select();

    try {
        document.execCommand('copy');
        showCopySuccess();
    } catch (err) {
        console.error('Copy failed:', err);
        showCopyError();
    } finally {
        document.body.removeChild(textArea);
    }
}

function showCopySuccess() {
    const lang = document.documentElement.lang || 'tk';
    const message = translations[lang]?.['actions.link_copied'] || 'Link copied!';

    // Show temporary success message on button
    const button = document.querySelector('[onclick="copyReferralLink()"], .copy-btn');
    if (button) {
        const originalText = button.textContent;
        const copyText = translations[lang]?.['profile.copy'] || 'Copy';
        button.textContent = '✓ ' + copyText;
        button.style.background = '#28a745';

        setTimeout(() => {
            button.textContent = originalText;
            button.style.background = '';
        }, 2000);
    }

    // Also show browser alert as fallback
    alert(message);
}

function showCopyError() {
    const lang = document.documentElement.lang || 'tk';
    const message = translations[lang]?.['messages.error'] || 'Error!';
    const tryAgain = translations[lang]?.['try_again_text'] || 'Try again';
    alert(message + ' ' + tryAgain);
}

// Language change event handling
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', function () {
        // Initial content update
        updateDynamicContent();

        // Listen for language changes
        document.addEventListener('languageChanged', function () {
            updateDynamicContent();
        });

        // Watch for HTML lang attribute changes
        const observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'lang') {
                    updateDynamicContent();
                }
            });
        });

        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['lang']
        });
    });
}

// Legacy compatibility function names
function updateProfileContent() {
    updateDynamicContent();
}

// Export for module systems (if needed)
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { translations, updateDynamicContent, copyReferralLink };
}

// === PULLY PATCH: Add missing RU / EN translations for payment buttons, success page, and profile ===
(function () {
    if (typeof translations === 'undefined') return;
    const ruAdd = {
        // Pay page buttons
        "pay.button_pay": "Оплатить",
        "pay.button_pay_remaining": "Оплатить",
        "pay.balance_deduction": "−",
        "pay.rub_from_balance": "₽ с баланса",
        "pay.terms_service": "Условия обслуживания",
        "pay.privacy_policy": "Политика конфиденциальности",
        // Success page
        "success.title": "Платеж успешен!",
        "success.subtitle_balance": "Средства успешно списаны с вашего баланса и переведены получателю.",
        "success.subtitle_card": "Ваш платеж успешно принят и обрабатывается.",
        "success.transaction_details": "Детали платежа",
        "success.payment_id": "ID платежа:",
        "success.service": "Услуга:",
        "success.recipient_phone": "Телефон получателя:",
        "success.amount": "Сумма:",
        "success.payment_method": "Способ оплаты:",
        "success.method_balance": "Оплата с баланса",
        "success.method_card": "Оплата картой",
        "success.status": "Статус:",
        "success.status_paid": "Оплачено",
        "success.status_processing": "Обрабатывается",
        "success.date": "Дата:",
        "success.updated_balance": "Обновленный баланс",
        "success.my_account": "Мой аккаунт",
        "success.new_payment": "Новый платеж",
        "success.home": "Главная",
        "success.share_title": "Расскажите друзьям!",
        "success.share_description": "Приглашайте друзей и получайте +{bonus} TMT бонус за каждого!",
        // Profile transaction table
        "profile.payment_id": "ID платежа",
        "profile.recipient_phone": "Телефон получателя",
        "profile.amount": "Сумма",
        "profile.currency": "Валюта",
        "profile.status": "Статус",
        "profile.date": "Дата"
    };
    const enAdd = {
        "pay.button_pay": "Pay",
        "pay.button_pay_remaining": "Pay",
        "pay.button_login": "Login and pay",
        "pay.terms_service": "Terms of Service",
        "pay.privacy_policy": "Privacy Policy",
        "pay.rub_from_balance": "₽ from balance",
        "success.title": "Payment Successful!",
        "success.subtitle_balance": "Funds successfully deducted from your balance and transferred to the recipient.",
        "success.subtitle_card": "Your payment has been accepted and is being processed.",
        "success.transaction_details": "Payment Details",
        "success.payment_id": "Payment ID:",
        "success.service": "Service:",
        "success.recipient_phone": "Recipient Phone:",
        "success.amount": "Amount:",
        "success.payment_method": "Payment Method:",
        "success.method_balance": "Balance Payment",
        "success.method_card": "Card Payment",
        "success.status": "Status:",
        "success.status_paid": "Paid",
        "success.status_processing": "Processing",
        "success.date": "Date:",
        "success.updated_balance": "Updated Balance",
        "success.my_account": "My Account",
        "success.new_payment": "New Payment",
        "success.home": "Home",
        "success.share_title": "Tell your friends!",
        "success.share_description": "Invite friends and get +{bonus} TMT bonus for each one!",
        "profile.payment_id": "Payment ID",
        "profile.recipient_phone": "Recipient Phone",
        "profile.amount": "Amount",
        "profile.currency": "Currency",
        "profile.status": "Status",
        "profile.date": "Date"
    };
    translations.ru = Object.assign({}, translations.ru || {}, ruAdd);
    translations.en = Object.assign({}, translations.en || {}, enAdd);
})();