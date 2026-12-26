# Test plan

Tester: ______  Date: ______  Version: ______  Moodle: ______  Theme: ______

## Setup

Moodle 5.0 to 5.3 with `theme_kenda` and `local_kenda`. A course with separate groups "A" and "B", six teachers (one in "A", one in
"B", four who may access all groups), a non-editing teacher and two students, one in each group. Messaging is on.

Automatic tests, from the Moodle root:

```
vendor/bin/phpunit --testsuite block_kenda_instructor_testsuite
php admin/tool/behat/cli/run.php --tags=@block_kenda_instructor
```

## Cases

- [ ] TP-01 Add the block to the course and enter office hours. A student sees names, pictures and the hours.
- [ ] TP-02 The student of group A does not see the teacher of group B.
- [ ] TP-03 The button for a message opens the conversation with the right person.
- [ ] TP-04 Turn messaging off for the site. The button is gone.
- [ ] TP-05 A teacher logs in: marked as online within five minutes. The teacher hides from others: no mark.
- [ ] TP-06 Set the number of teachers to 2, then to 5. Never more than that, and the sixth one is not listed.
- [ ] TP-07 As a teacher, the own name is not in the list.
- [ ] TP-08 End the enrolment of a teacher. The name disappears.
- [ ] TP-09 Office hours with a line break, "Mon & Wed" and `<b>9:00</b>`. All of it is shown as text.
- [ ] TP-10 A course without teachers: no empty box for students, an explanation while editing.
- [ ] TP-11 Back up and restore the course. The office hours are in the copy.
- [ ] TP-12 The block in Boost, in dark mode, and 390 pixels wide.
- [ ] TP-13 Try to add it to the dashboard. It is not offered.

## Real test

Add the block to the default blocks of ten real courses. In each, compare the list with **Participants** filtered by teacher. Nobody who
only has a role above the course may be listed as a contact without teaching there.

## Tracing a problem

Somebody is missing: the block lists people who can see all grades of the course. Check this right for the role, then the groups, then the
state of the enrolment. A report needs the group mode of the course, the roles and the settings of the block.
