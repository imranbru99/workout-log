# Setlog

Setlog is one exercise, the sets, the load, and whether it was the main lift.

![List of Workout Log records in Setlog](docs/screenshots/list.svg)

![New Sets form in Setlog](docs/screenshots/form.svg)

![Pocket view of Setlog](docs/screenshots/pocket.svg)

Setlog is the Workout Log for a person in Colombo. The only working list in the admin is **Sets**. Records live in `workout_sets`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Setlog when they need exercise written down before the day moves on. Setlog is one exercise, the sets, the load, and whether it was the main lift. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Sets, and add a row. Each row is one workout log entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Setlog screens, not a shared mock. The list shows saved rows. The form shows a new sets entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Exercise, Sets, Load, Main lift.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Exercise | `exercise` | string | free value |
| Sets | `sets` | int | free value |
| Load | `load` | decimal | free value |
| Main lift | `main_lift` | bool | free value |
| Note | `note` | text | free value |

- **Exercise** (`exercise`) is the string a person fills when they are working in Setlog. On the Sets screen it is not optional decoration. Example: Exercise 1.
- **Sets** (`sets`) is the int a person fills when they are working in Setlog. On the Sets screen it is not optional decoration. Example: 3.
- **Load** (`load`) is the decimal a person fills when they are working in Setlog. On the Sets screen it is not optional decoration. Example: 18.50.
- **Main lift** (`main_lift`) is the bool a person fills when they are working in Setlog. On the Sets screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Setlog. On the Sets screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Exercise | Sets | Load | Main lift | Note |
| --- | --- | --- | --- | --- |
| Exercise 1 | 3 | 18.50 | yes | Notes for note on record 1. |
| Exercise 2 | 7 | 36.50 | no | Notes for note on record 2. |
| Exercise 3 | 11 | 54.50 | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many sets rows exist.
3. Open **Sets**.
4. Create a row. Start with **Exercise**.
5. Fill Sets, Load, Main lift, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Setlog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on workout log.

## Road ahead

- Export the `workout_sets` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Sets** falls due.
- Let two people share one Setlog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open sets rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

