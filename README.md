=== PB MEDIA INSERT HEAD - FOOTER ===
Contributors: pbmedia
Tags: header, footer, custom code, scripts, analytics, tag manager, tracking
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 8.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Globalnie wstrzykuje dowolny kod HTML, JS i CSS do hooków wp_head oraz wp_footer w całej instalacji WordPress.

== Description ==

**PB MEDIA INSERT HEAD - FOOTER** to lekka, produkcyjna wtyczka, która pozwala administratorom WordPress wstawiać dowolny kod (HTML / JavaScript / CSS) globalnie do sekcji `<head>` i przed zamknięciem `</body>` na wszystkich stronach frontendu.

**Najczęstsze zastosowania:**

* Google Analytics 4 / Google Tag Manager
* Meta (Facebook) Pixel
* Hotjar, Microsoft Clarity, Matomo i inne narzędzia analityczne
* Skrypty czatów (LiveChat, Tawk.to, Tidio)
* Verification meta-tagi (Search Console, Bing Webmaster, Pinterest)
* Niestandardowe style CSS i fragmenty JavaScript

**Kluczowe cechy:**

* Czysty, lekki kod (PHP 8.2+, OOP, namespace, typed properties)
* Dwa pola: jedno dla `wp_head`, drugie dla `wp_footer`
* Dostęp tylko dla użytkowników z uprawnieniem `manage_options`
* Ochrona CSRF (nonce) na formularzach
* Zgodność z WordPress Coding Standards
* Pełne czyszczenie bazy danych przy deinstalacji
* Wsparcie dla multisite

== Installation ==

1. Wgraj folder `pb-media-insert-head-footer` do `/wp-content/plugins/` lub zainstaluj ZIP przez panel **Wtyczki → Dodaj nową → Wgraj wtyczkę**.
2. Aktywuj wtyczkę w panelu **Wtyczki**.
3. Przejdź do **INSERT CODE HEAD - FOOTER** w lewym menu wp-admin.
4. Wklej swój kod do odpowiedniego pola i kliknij **Zapisz zmiany**.

== Frequently Asked Questions ==

= Czy plugin filtruje wstawiany kod? =

Nie. Plugin świadomie pozwala na zapis surowego kodu — analogicznie jak wbudowany edytor motywów WordPressa. Dostęp mają wyłącznie administratorzy.

= Czy plugin działa z cache'em (np. WP Rocket, LiteSpeed)? =

Tak. Kod jest renderowany przez standardowe hooki `wp_head` i `wp_footer`, więc poprawnie trafia do cache'owanego HTML-a.

= Czy plugin obsługuje multisite? =

Tak. Każda witryna w sieci ma własne, niezależne ustawienia. Skrypt deinstalacyjny czyści dane na wszystkich blogach.

= Co się stanie z moim kodem po odinstalowaniu wtyczki? =

Zostanie permanentnie usunięty z bazy danych (`uninstall.php`).

== Changelog ==

= 1.0.0 =
* Pierwsze wydanie publiczne.

== Upgrade Notice ==

= 1.0.0 =
Pierwsze wydanie.
