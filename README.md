# Lateping

Lateping is a chase: the invoice, the days late, and whether you sent the note.

![List of Late Payment Reminder records in Lateping](docs/screenshots/list.svg)

![New Late pay form in Lateping](docs/screenshots/form.svg)

![Pocket view of Lateping](docs/screenshots/pocket.svg)

Lateping is the Late Payment Reminder for a person in Penang. The only working list in the admin is **Late pay**. Records live in `late_pings`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Lateping when they need invoice written down before the day moves on. Lateping is a chase: the invoice, the days late, and whether you sent the note. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Late pay, and add a row. Each row is one late payment reminder entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Lateping screens, not a shared mock. The list shows saved rows. The form shows a new late pay entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Invoice, Days late, Note sent, Note.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Invoice | `invoice_no` | string | free value |
| Days late | `days_late` | int | free value |
| Note sent | `sent` | bool | free value |
| Note | `note` | text | free value |

- **Invoice** (`invoice_no`) is the string a person fills when they are working in Lateping. On the Late pay screen it is not optional decoration. Example: Invoice 1.
- **Days late** (`days_late`) is the int a person fills when they are working in Lateping. On the Late pay screen it is not optional decoration. Example: 3.
- **Note sent** (`sent`) is the bool a person fills when they are working in Lateping. On the Late pay screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Lateping. On the Late pay screen it is not optional decoration. Example: Notes for note on record 1..

## Sample entries

| Invoice | Days late | Note sent | Note |
| --- | --- | --- | --- |
| Invoice 1 | 3 | yes | Notes for note on record 1. |
| Invoice 2 | 7 | no | Notes for note on record 2. |
| Invoice 3 | 11 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many late pay rows exist.
3. Open **Late pay**.
4. Create a row. Start with **Invoice**.
5. Fill Days late, Note sent, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Lateping does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on late payment reminder.

## Later

- Export the `late_pings` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Days late** falls due.
- Let two people share one Lateping login without overwriting each other's last edit.
- Add a quiet weekly email that lists open late pay rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

