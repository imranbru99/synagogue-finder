# Shulnear

Shulnear lists a synagogue, the nusach of the service, the city, and the Shabbat minyan time you last checked.

![List in Shulnear](docs/screenshots/list.svg)

![Form in Shulnear](docs/screenshots/form.svg)

![Pocket view of Shulnear](docs/screenshots/pocket.svg)

Shulnear is a Judaism desk for **Synagogue Finder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Shuls** and **Households**.

## The practice

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Shulnear, that week is not a banner. You open **Shuls** and write **Shul** while the date is still true. Shulnear lists a synagogue, the nusach of the service, the city, and the Shabbat minyan time you last checked.

## Visuals

The three pictures are this product. The list shows saved shuls rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Shul | `shul_name` | string | written by the steward |
| Nusach | `nusach` | select | ashkenaz, sefard, edot, renewal |
| City | `city_name` | string | written by the steward |
| Shabbat minyan | `shabbat_minyan` | string | written by the steward |
| Checked | `checked_on` | date | written by the steward |
| Visited | `visited` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Shul.** On the Shuls form this is the string a steward fills for Shulnear. A saved example from the seeder looks like: Shul 1.

**Nusach.** On the Shuls form this is the select a steward fills for Shulnear. A saved example from the seeder looks like: ashkenaz.

**City.** On the Shuls form this is the string a steward fills for Shulnear. A saved example from the seeder looks like: City 1.

**Shabbat minyan.** On the Shuls form this is the string a steward fills for Shulnear. A saved example from the seeder looks like: Shabbat minyan 1.

**Checked.** On the Shuls form this is the date a steward fills for Shulnear. A saved example from the seeder looks like: 2026-12-02.

**Visited.** On the Shuls form this is the bool a steward fills for Shulnear. A saved example from the seeder looks like: yes.

**Note.** On the Shuls form this is the text a steward fills for Shulnear. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Shul | Nusach | City | Shabbat minyan | Checked | Visited | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Shul 1 | ashkenaz | City 1 | Shabbat minyan 1 | 2026-12-02 | yes | Notes for note on record 1. |
| Shul 2 | sefard | City 2 | Shabbat minyan 2 | 2026-12-03 | no | Notes for note on record 2. |
| Shul 3 | edot | City 3 | Shabbat minyan 3 | 2026-12-04 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Shuls can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts shuls rows and households.
3. Open **Shuls**. Edit a seeded row or create one.
4. Fill Shul, Nusach, City, Shabbat minyan, Checked, Visited, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Shulnear does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `shul_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Nusach** falls due.
- Let two people edit the same Shulnear row without overwriting each other’s last note.
- Keep a weekly digest that lists open shuls rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

