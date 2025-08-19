# Content Search in Website Files

Un semplice script **PHP standalone** per cercare ricorsivamente stringhe di testo nei file di un sito web (es. in `public_html`).

Lo script mostra:
- 📂 il percorso completo del file che contiene il termine
- 📄 il numero di riga
- 🟨 la riga con il termine evidenziato

Perfetto per debug rapidi su CMS come **PrestaShop**, **WordPress**, o qualsiasi progetto PHP/HTML.

---

## 🚀 Installazione

1. Scarica il file [`search.php`](search.php)
2. Caricalo nella root del tuo sito (`public_html` o equivalente)

---

## 🔎 Utilizzo

Apri lo script dal browser, ad esempio:
Apri lo script dal browser, ad esempio:

https://tuodominio.it/search.php

less
Copia
Modifica

Ti troverai davanti a un form in cui inserire la stringa da cercare (es. `tracking_script.tpl`).

Risultato di esempio:

/home/user/public_html/modules/sendinblue/sendinblue.php
Riga 322: return $this->display(FILE, 'views/templates/front/<span class="highlight">tracking_script.tpl</span>');

yaml
Copia
Modifica

---

## ⚙️ Configurazione

- Per default, lo script cerca nei file con estensioni:
  - `.php`, `.tpl`, `.html`, `.htm`, `.js`, `.css`  
- Puoi aggiungerne altre modificando questa riga:

```php
if (!preg_match('/\.(php|tpl|html|htm|js|css)$/i', $filepath)) continue;
```

---

## ⚠️ Sicurezza
Non lasciare questo script pubblico online!
Chiunque potrebbe usarlo per esplorare i tuoi file.

Dopo aver finito la ricerca:
- Eliminalo dal server
- oppure proteggilo con password (es. .htaccess)

---

## 📜 Licenza
MIT License — puoi usarlo, modificarlo e distribuirlo liberamente.
