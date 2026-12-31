# Kenda teacher

A block for Moodle that shows who teaches a course and how to reach them.

Students with a question need to know whom to ask, and when. This block names the teachers of the course and shows their office hours. A
button next to each name opens a message.

Kenda is a hobby project, inspired by watching a little kid navigate a Moodle LMS. Version 0.1.1 is a development version and
**not ready for production**.

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/figure-1-dark.svg"><img src="docs/images/figure-1-light.svg" width="100%" alt="Figure 1. A course with groups A and B and three teachers. Field belongs to group A, Winter to group B, Okafor to both. A student in group A sees Field and Okafor, a student in group B sees Okafor and Winter. Both see the same text with office hours."></picture>

*Figure 1. With separate groups, students see the teachers of their own group. The office hours are the same for all.*

> [!IMPORTANT]
> **Which plugins are needed.** This block needs the [Kenda theme](https://github.com/nexterday/moodle-theme_kenda)
> (`theme_kenda`) and the [Kenda engine](https://github.com/nexterday/moodle-local_kenda) (`local_kenda`). The theme must be
> installed, but the site may use another one. The blocks [Next step](https://github.com/nexterday/moodle-block_kenda_nextup) and
> [Quick links](https://github.com/nexterday/moodle-block_kenda_vault) are optional.

## What students see

![The block with two teachers, their message buttons and the office hours](docs/screenshots/block.png)

*Figure 2. The block in a course. The people are made up.*

## Rules

<picture><source media="(prefers-color-scheme: dark)" srcset="docs/images/table-rules-dark.svg"><img src="docs/images/table-rules-light.svg" width="100%" alt="Who is listed? People who can see all grades of the course. How many? One to five; three if nothing is set. Who is left out? Suspended people, and the person who is looking. When is there a button? When the site allows a message to this person. When is &quot;Online now&quot; shown? When the site and the person allow it."></picture>

Teachers write the office hours as plain text in the settings of the block, for example "Tuesday, 10:00 to 12:00, room 204".

## Scope

All teachers of a course share one text with office hours. The block does not read a calendar and offers no booking. It can be added
to courses and activities, once on each page. By default, teachers and managers may add it.

## Evidence

Version 0.1.1 passes 5 unit tests and 2 browser scenarios on Moodle 5.0 and 5.3, with PostgreSQL and Chrome. It was tested with the
Kenda theme and with Boost; other themes were not tried.

Not tested: Moodle 5.1 and 5.2, MySQL, Safari, real phones. Try it on a copy of your site first. The
[test plan](docs/TEST_PLAN.md) says how to repeat the tests.

## Operation

The block needs Moodle 5.0 to 5.3 and PHP 8.2 or later.

1. Install the Kenda theme, then the Kenda engine.
2. Copy this plugin to `blocks/kenda_instructor` (`public/blocks/kenda_instructor` from Moodle 5.1).
3. Open **Site administration > Notifications** and follow the steps.

The block stores no data about people. The office hours are part of its settings and of course backups.

Further reading: [changes](CHANGELOG.md), [upgrading](UPGRADING.md), [support](SUPPORT.md), [contributing](CONTRIBUTING.md).
Please report security problems as described in the [security policy](SECURITY.md).

## Colophon

| Checks on `main` | Current release | Moodle | Licence |
|:--|:--|:--|:--|
| [![Result of the latest checks](https://img.shields.io/github/actions/workflow/status/nexterday/moodle-block_kenda_instructor/ci.yml?branch=main&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_instructor/actions/workflows/ci.yml) | [![Latest release](https://img.shields.io/github/v/release/nexterday/moodle-block_kenda_instructor?include_prereleases&style=flat-square&label=&color=57534c)](https://github.com/nexterday/moodle-block_kenda_instructor/releases) | 5.0 to 5.3 | [GNU GPL v3 or later](LICENSE) |

Copyright 2026 [Nexterday](https://github.com/nexterday). Use at your own risk.
