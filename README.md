# Kenda teacher

A block for Moodle that shows who teaches a course and how to reach them.

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/overview-dark.svg"><img src="docs/images/overview-light.svg" width="100%" alt="Without the block, a course is a crowd of people, and a student does not know whom to ask and when. With the block, the student sees two teachers, Jonas Field and Mara Winter, each with a button to write a message, and the office hours: Tuesday, 10:00 to 12:00, room 204."></picture>

Students see it beside a course and its activities. Teachers write the office hours once; the names come from the course.

Kenda is a hobby project, inspired by watching a little kid navigate a Moodle LMS. Version 0.1.1 is a development version and
**not ready for production**.

> [!IMPORTANT]
> **Which plugins are needed.** This block needs two others: the [Kenda theme](https://github.com/nexterday/moodle-theme_kenda)
> (`theme_kenda`), which finds the teachers of a course, and the
> [Kenda engine](https://github.com/nexterday/moodle-local_kenda) (`local_kenda`), which adds presets, a list of work to grade and an inbox. The theme
> must be installed, but the site may use another one.
>
> The other two blocks are optional: [Next step](https://github.com/nexterday/moodle-block_kenda_nextup) shows what to do next in the course, [Quick links](https://github.com/nexterday/moodle-block_kenda_vault) leads to places such as the library.

## What happens when ...

Three cases with the same teachers: Field, Okafor and Winter. All people are made up.

### ... the course has groups?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-1-dark.svg"><img src="docs/images/scene-1-light.svg" width="100%" alt="Three steps. Lena is in group A and sees the teachers Field, group A, and Okafor, both groups. She moves to group B. Now she sees Okafor and Winter, group B, and Field is no longer listed."></picture>

**Teacher:** sets the course to separate groups. Without this setting, students see the teachers of all groups. A teacher without a
group is shown to everybody. The office hours are one text for all groups.

### ... a teacher leaves the course?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-2-dark.svg"><img src="docs/images/scene-2-light.svg" width="100%" alt="Three steps. The block lists Field, Okafor and Winter, and the office hours name Field. The enrolment of Field ends. The name Field is gone from the list, but the text with the office hours still names Field and has to be changed by hand."></picture>

**Teacher:** corrects the office hours in the settings of the block. The names need no care.

### ... a teacher does not want messages from students?

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/scene-3-dark.svg"><img src="docs/images/scene-3-light.svg" width="100%" alt="Three steps. Field and Winter both have a button for messages. Winter chooses in Moodle that only contacts may write. The button beside Winter is gone, and the name and the office hours stay."></picture>

**Teacher:** decides this in the own message preferences. If the site has messaging turned off, nobody has a button.

## On the page

![The block with two teachers, their message buttons and the office hours](docs/screenshots/block.png)

*The office hours are plain text, for example "Tuesday, 10:00 to 12:00, room 204".*

## Who is listed

- People who can see all grades of the course. This is a right, not the name of a role.
- One to five of them; three if nothing is set.
- Not the person who is looking, and nobody who is suspended.

*Online now* appears beside a name only when the site and the person allow it.

## What it cannot do

- **Office hours of single people.** All teachers of a course share one text.
- **Bookings.** The block does not read a calendar, and no appointment can be made.
- **The dashboard.** It can be added to courses and activities, once on each page.

## Evidence

Version 0.1.1 passes 5 unit tests and 2 browser scenarios on Moodle 5.0 and 5.3, with PostgreSQL and Chrome. It was tested with the
Kenda theme and with Boost; other themes were not tried.

Not tested: Moodle 5.1 and 5.2, MySQL, Safari, real phones. Try it on a copy of your site first. The
[test plan](docs/TEST_PLAN.md) says how to repeat the tests.

## Set it up

The block needs Moodle 5.0 to 5.3 and PHP 8.2 or later.

1. Install the Kenda theme, then the Kenda engine.
2. Copy this plugin to `blocks/kenda_instructor` (`public/blocks/kenda_instructor` from Moodle 5.1).
3. Open **Site administration > Notifications** and follow the steps.
4. In a course, turn editing on, add the block **Your teachers**, and write the office hours.

By default, teachers and managers may add it. The block stores no data about people. The office hours are part of its settings and of course
backups.

## Read more

| You want to | Page |
|:--|:--|
| Repeat the tests | [Test plan](docs/TEST_PLAN.md) |
| Install a new version | [Upgrading](UPGRADING.md), [changes](CHANGELOG.md) |
| Ask for help or take part | [Support](SUPPORT.md), [contributing](CONTRIBUTING.md) |
| Report a security problem | [Security policy](SECURITY.md) |

## Colophon

| Checks on `main` | Current release | Moodle | Licence |
|:--|:--|:--|:--|
| [![Result of the latest checks](https://img.shields.io/github/actions/workflow/status/nexterday/moodle-block_kenda_instructor/ci.yml?branch=main&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_instructor/actions/workflows/ci.yml) | [![Latest release](https://img.shields.io/github/v/release/nexterday/moodle-block_kenda_instructor?include_prereleases&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_instructor/releases) | 5.0 to 5.3 | [GNU GPL v3 or later](LICENSE) |

Copyright 2026 [Nexterday](https://github.com/nexterday). Use at your own risk.
