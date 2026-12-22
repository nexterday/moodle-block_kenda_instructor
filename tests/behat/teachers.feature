@block @block_kenda_instructor
Feature: See the teachers of a course in a block
  In order to get help
  As a person who learns
  I need to know who teaches the course and when I can reach them

  Background:
    Given the following "users" exist:
      | username | firstname | lastname |
      | student1 | Sam       | Student  |
      | teacher1 | Terry     | Teacher  |
    And the following "courses" exist:
      | fullname | shortname |
      | Biology  | BIO       |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | student1 | BIO    | student        |
      | teacher1 | BIO    | editingteacher |

  @javascript
  Scenario Outline: A teacher adds the block with office hours
    Given the following config values are set as admin:
      | theme | <theme> |
    And I am on the "Biology" course page logged in as "teacher1"
    And I turn editing mode on
    And I add the "Your teachers..." block
    And I set the field "Office hours" to "Tuesday, 10:00, room 204"
    And I press "Save changes"
    When I am on the "Biology" course page logged in as "student1"
    Then I should see "Terry Teacher" in the "Your teachers" "block"
    And I should see "Tuesday, 10:00, room 204" in the "Your teachers" "block"
    And I click on "Write a message: Terry Teacher" "link" in the "Your teachers" "block"
    And I should see "Terry Teacher"

    Examples:
      | theme |
      | kenda |
      | boost |
