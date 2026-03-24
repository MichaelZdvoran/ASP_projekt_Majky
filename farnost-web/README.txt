Struktura projektu:
- index.php = úvodní stránka
- akce.php = seznam akcí
- kontakt.php = formulář pro zprávu adminovi
- admin-login.php = přihlášení admina (admin/admin)
- admin.php = seznam zpráv pro admina
- send-message.php = zpracování formuláře
- send-reply.php = odeslání odpovědi přes PHP mail()
- logout.php = odhlášení admina
- style.css = společné styly
- js/common.js = přepínání tématu
- js/contact.js = validace formuláře kontaktu
- js/admin-login.js = validace admin loginu
- data/messages.json = uložené zprávy

Poznámka:
Automatické odesílání odpovědí funguje jen na serveru s podporou PHP a správně nastaveným mail().
Na localhostu bez mail serveru se e-mail nemusí skutečně odeslat.
