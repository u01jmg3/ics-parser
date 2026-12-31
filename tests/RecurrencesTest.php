<?php

use ICal\ICal;
use PHPUnit\Framework\TestCase;

class RecurrencesTest extends TestCase
{
    // phpcs:disable Generic.Arrays.DisallowLongArraySyntax
    // phpcs:disable Squiz.Commenting.FunctionComment
    // phpcs:disable Squiz.Commenting.VariableComment

    private $originalTimeZone = null;

    /**
     * @before
     */
    public function setUpFixtures()
    {
        $this->originalTimeZone = date_default_timezone_get();
    }

    /**
     * @after
     */
    public function tearDownFixtures()
    {
        date_default_timezone_set($this->originalTimeZone);
    }

    public function testYearlyFullDayTimeZoneBerlin()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20000301', 'message' => '1st event, CET: '),
            array('index' => 1, 'dateString' => '20010301T000000', 'message' => '2nd event, CET: '),
            array('index' => 2, 'dateString' => '20020301T000000', 'message' => '3rd event, CET: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART;VALUE=DATE:20000301',
                'DTEND;VALUE=DATE:20000302',
                'RRULE:FREQ=YEARLY;WKST=SU;COUNT=3',
            ),
            3,
            $checks
        );
    }

    public function testMonthlyFullDayTimeZoneBerlin()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20000301', 'message' => '1st event, CET: '),
            array('index' => 1, 'dateString' => '20000401T000000', 'message' => '2nd event, CEST: '),
            array('index' => 2, 'dateString' => '20000501T000000', 'message' => '3rd event, CEST: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART;VALUE=DATE:20000301',
                'DTEND;VALUE=DATE:20000302',
                'RRULE:FREQ=MONTHLY;BYMONTHDAY=1;WKST=SU;COUNT=3',
            ),
            3,
            $checks
        );
    }

    public function testMonthlyFullDayTimeZoneBerlinSummerTime()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20180701', 'message' => '1st event, CEST: '),
            array('index' => 1, 'dateString' => '20180801T000000', 'message' => '2nd event, CEST: '),
            array('index' => 2, 'dateString' => '20180901T000000', 'message' => '3rd event, CEST: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART;VALUE=DATE:20180701',
                'DTEND;VALUE=DATE:20180702',
                'RRULE:FREQ=MONTHLY;WKST=SU;COUNT=3',
            ),
            3,
            $checks
        );
    }

    public function testMonthlyFullDayTimeZoneBerlinFromFile()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20180701', 'message' => '1st event, CEST: '),
            array('index' => 1, 'dateString' => '20180801T000000', 'message' => '2nd event, CEST: '),
            array('index' => 2, 'dateString' => '20180901T000000', 'message' => '3rd event, CEST: '),
        );
        $this->assertEventFile(
            'Europe/Berlin',
            './tests/ical/ical-monthly.ics',
            25,
            $checks
        );
    }

    public function testIssue196FromFile()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20191105T190000', 'timezone' => 'Europe/Berlin', 'message' => '1st event, CEST: '),
            array('index' => 1, 'dateString' => '20191106T190000', 'timezone' => 'Europe/Berlin', 'message' => '2nd event, CEST: '),
            array('index' => 2, 'dateString' => '20191107T190000', 'timezone' => 'Europe/Berlin', 'message' => '3rd event, CEST: '),
            array('index' => 3, 'dateString' => '20191108T190000', 'timezone' => 'Europe/Berlin', 'message' => '4th event, CEST: '),
            array('index' => 4, 'dateString' => '20191109T170000', 'timezone' => 'Europe/Berlin', 'message' => '5th event, CEST: '),
            array('index' => 5, 'dateString' => '20191110T180000', 'timezone' => 'Europe/Berlin', 'message' => '6th event, CEST: '),
        );
        $this->assertEventFile(
            'UTC',
            './tests/ical/issue-196.ics',
            7,
            $checks
        );
    }

    public function testIssue340FromFile()
    {
        $this->assertEventFile(
            'UTC',
            './tests/ical/issue-340.ics',
            1,
            array(
                array('index' => 0, 'dateString' => '20230112T180000', 'timezone' => 'Europe/Berlin', 'message' => '')
            )
        );
    }

    public function testIssue343FromFile()
    {
        $this->assertEventFile(
            'UTC',
            './tests/ical/issue-343.ics',
            1,
            array(
                array('index' => 0, 'dateString' => '20240923T100000', 'message' => '')
            )
        );
    }

    public function testWeeklyFullDayTimeZoneBerlin()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20000301', 'message' => '1st event, CET: '),
            array('index' => 1, 'dateString' => '20000308T000000', 'message' => '2nd event, CET: '),
            array('index' => 2, 'dateString' => '20000315T000000', 'message' => '3rd event, CET: '),
            array('index' => 3, 'dateString' => '20000322T000000', 'message' => '4th event, CET: '),
            array('index' => 4, 'dateString' => '20000329T000000', 'message' => '5th event, CEST: '),
            array('index' => 5, 'dateString' => '20000405T000000', 'message' => '6th event, CEST: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART;VALUE=DATE:20000301',
                'DTEND;VALUE=DATE:20000302',
                'RRULE:FREQ=WEEKLY;WKST=SU;COUNT=6',
            ),
            6,
            $checks
        );
    }

    public function testDailyFullDayTimeZoneBerlin()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20000301', 'message' => '1st event, CET: '),
            array('index' => 1, 'dateString' => '20000302T000000', 'message' => '2nd event, CET: '),
            array('index' => 30, 'dateString' => '20000331T000000', 'message' => '31st event, CEST: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART;VALUE=DATE:20000301',
                'DTEND;VALUE=DATE:20000302',
                'RRULE:FREQ=DAILY;WKST=SU;COUNT=31',
            ),
            31,
            $checks
        );
    }

    public function testWeeklyFullDayTimeZoneBerlinLocal()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20000301T000000', 'message' => '1st event, CET: '),
            array('index' => 1, 'dateString' => '20000308T000000', 'message' => '2nd event, CET: '),
            array('index' => 2, 'dateString' => '20000315T000000', 'message' => '3rd event, CET: '),
            array('index' => 3, 'dateString' => '20000322T000000', 'message' => '4th event, CET: '),
            array('index' => 4, 'dateString' => '20000329T000000', 'message' => '5th event, CEST: '),
            array('index' => 5, 'dateString' => '20000405T000000', 'message' => '6th event, CEST: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART;TZID=Europe/Berlin:20000301T000000',
                'DTEND;TZID=Europe/Berlin:20000302T000000',
                'RRULE:FREQ=WEEKLY;WKST=SU;COUNT=6',
            ),
            6,
            $checks
        );
    }

    public function testRFCDaily10NewYork()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '19970902T090000', 'timezone' => 'America/New_York', 'message' => '1st event, EDT: '),
            array('index' => 1, 'dateString' => '19970903T090000', 'timezone' => 'America/New_York', 'message' => '2nd event, EDT: '),
            array('index' => 9, 'dateString' => '19970911T090000', 'timezone' => 'America/New_York', 'message' => '10th event, EDT: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART;TZID=America/New_York:19970902T090000',
                'RRULE:FREQ=DAILY;COUNT=10',
            ),
            10,
            $checks
        );
    }

    public function testRFCDaily10Berlin()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '19970902T090000', 'timezone' => 'Europe/Berlin', 'message' => '1st event, CEST: '),
            array('index' => 1, 'dateString' => '19970903T090000', 'timezone' => 'Europe/Berlin', 'message' => '2nd event, CEST: '),
            array('index' => 9, 'dateString' => '19970911T090000', 'timezone' => 'Europe/Berlin', 'message' => '10th event, CEST: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART;TZID=Europe/Berlin:19970902T090000',
                'RRULE:FREQ=DAILY;COUNT=10',
            ),
            10,
            $checks
        );
    }

    public function testStartDateIsExdateUsingUntil()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20190918T095000', 'timezone' => 'Europe/London', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20191002T095000', 'timezone' => 'Europe/London', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20191016T095000', 'timezone' => 'Europe/London', 'message' => '3rd event: '),
        );
        $this->assertVEVENT(
            'Europe/London',
            array(
                'DTSTART;TZID=Europe/London:20190911T095000',
                'RRULE:FREQ=WEEKLY;WKST=SU;UNTIL=20191027T235959Z;BYDAY=WE',
                'EXDATE;TZID=Europe/London:20191023T095000',
                'EXDATE;TZID=Europe/London:20191009T095000',
                'EXDATE;TZID=Europe/London:20190925T095000',
                'EXDATE;TZID=Europe/London:20190911T095000',
            ),
            3,
            $checks
        );
    }

    public function testStartDateIsExdateUsingCount()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20190918T095000', 'timezone' => 'Europe/London', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20191002T095000', 'timezone' => 'Europe/London', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20191016T095000', 'timezone' => 'Europe/London', 'message' => '3rd event: '),
        );
        $this->assertVEVENT(
            'Europe/London',
            array(
                'DTSTART;TZID=Europe/London:20190911T095000',
                'RRULE:FREQ=WEEKLY;WKST=SU;COUNT=7;BYDAY=WE',
                'EXDATE;TZID=Europe/London:20191023T095000',
                'EXDATE;TZID=Europe/London:20191009T095000',
                'EXDATE;TZID=Europe/London:20190925T095000',
                'EXDATE;TZID=Europe/London:20190911T095000',
            ),
            3,
            $checks
        );
    }

    public function testCountWithExdate()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20200323T050000', 'timezone' => 'Europe/Paris', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20200324T050000', 'timezone' => 'Europe/Paris', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20200327T050000', 'timezone' => 'Europe/Paris', 'message' => '3rd event: '),
        );
        $this->assertVEVENT(
            'Europe/London',
            array(
                'DTSTART;TZID=Europe/Paris:20200323T050000',
                'DTEND;TZID=Europe/Paris:20200323T070000',
                'RRULE:FREQ=DAILY;COUNT=5',
                'EXDATE;TZID=Europe/Paris:20200326T050000',
                'EXDATE;TZID=Europe/Paris:20200325T050000',
                'DTSTAMP:20200318T141057Z',
            ),
            3,
            $checks
        );
    }

    public function testRFCDaily10BerlinFromNewYork()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '19970902T090000', 'timezone' => 'Europe/Berlin', 'message' => '1st event, CEST: '),
            array('index' => 1, 'dateString' => '19970903T090000', 'timezone' => 'Europe/Berlin', 'message' => '2nd event, CEST: '),
            array('index' => 9, 'dateString' => '19970911T090000', 'timezone' => 'Europe/Berlin', 'message' => '10th event, CEST: '),
        );
        $this->assertVEVENT(
            'America/New_York',
            array(
                'DTSTART;TZID=Europe/Berlin:19970902T090000',
                'RRULE:FREQ=DAILY;COUNT=10',
            ),
            10,
            $checks
        );
    }

    public function testExdatesInDifferentTimeZone()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20170503T190000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20170510T190000', 'message' => '2nd event: '),
            array('index' => 9, 'dateString' => '20170712T190000', 'message' => '10th event: '),
            array('index' => 19, 'dateString' => '20171004T190000', 'message' => '20th event: '),
        );
        $this->assertVEVENT(
            'America/Chicago',
            array(
                'DTSTART;TZID=America/Chicago:20170503T190000',
                'RRULE:FREQ=WEEKLY;BYDAY=WE;WKST=SU;UNTIL=20180101',
                'EXDATE:20170601T000000Z',
                'EXDATE:20170803T000000Z',
                'EXDATE:20170824T000000Z',
                'EXDATE:20171026T000000Z',
                'EXDATE:20171102T000000Z',
                'EXDATE:20171123T010000Z',
                'EXDATE:20171221T010000Z',
            ),
            28,
            $checks
        );
    }

    public function testYearlyWithBySetPos()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '19970306T090000', 'message' => '1st occurrence: '),
            array('index' => 1, 'dateString' => '19970313T090000', 'message' => '2nd occurrence: '),
            array('index' => 2, 'dateString' => '19970325T090000', 'message' => '3rd occurrence: '),
            array('index' => 3, 'dateString' => '19980305T090000', 'message' => '4th occurrence: '),
            array('index' => 4, 'dateString' => '19980312T090000', 'message' => '5th occurrence: '),
            array('index' => 5, 'dateString' => '19980326T090000', 'message' => '6th occurrence: '),
            array('index' => 9, 'dateString' => '20000307T090000', 'message' => '10th occurrence: '),
        );
        $this->assertVEVENT(
            'America/New_York',
            array(
                'DTSTART;TZID=America/New_York:19970306T090000',
                'RRULE:FREQ=YEARLY;COUNT=10;BYMONTH=3;BYDAY=TU,TH;BYSETPOS=2,4,-2',
            ),
            10,
            $checks
        );
    }

    public function testDailyWithByMonthDay()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20000206T120000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20000211T120000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20000216T120000', 'message' => '3rd event: '),
            array('index' => 4, 'dateString' => '20000226T120000', 'message' => '5th event, transition from February to March: '),
            array('index' => 5, 'dateString' => '20000301T120000', 'message' => '6th event, transition to March from February: '),
            array('index' => 11, 'dateString' => '20000331T120000', 'message' => '12th event, transition from March to April: '),
            array('index' => 12, 'dateString' => '20000401T120000', 'message' => '13th event, transition to April from March: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART:20000206T120000',
                'DTEND:20000206T130000',
                'RRULE:FREQ=DAILY;BYMONTHDAY=1,6,11,16,21,26,31;COUNT=16',
            ),
            16,
            $checks
        );
    }

    public function testDailyWithByDay()
    {
        // Thunderbird writes its "Every Weekday" option like this
        $checks = array(
            array('index' => 0, 'dateString' => '20241031T090000', 'message' => '1st event, Thursday: '),
            array('index' => 1, 'dateString' => '20241101T090000', 'message' => '2nd event, Friday: '),
            array('index' => 2, 'dateString' => '20241104T090000', 'message' => '3rd event, Monday: '),
            array('index' => 6, 'dateString' => '20241108T090000', 'message' => '7th event, Friday: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART:20241031T090000',
                'DTEND:20241031T093000',
                'RRULE:FREQ=DAILY;BYDAY=MO,TU,WE,TH,FR;COUNT=7',
            ),
            7,
            $checks
        );
    }

    public function testDailyWithByMonthAndByDay()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20240930T090000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20241202T090000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20241209T090000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20241216T090000', 'message' => '4th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20240930T090000',
                'DTEND:20240930T093000',
                'RRULE:FREQ=DAILY;BYMONTH=9,12;BYDAY=MO;COUNT=4',
            ),
            4,
            $checks
        );
    }

    public function testWeeklyWithByMonth()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20240903T180000', 'message' => '1st event: '),
            array('index' => 17, 'dateString' => '20241031T180000', 'message' => '18th event, last one in October: '),
            array('index' => 18, 'dateString' => '20250902T180000', 'message' => '19th event, first one of the next year: '),
            array('index' => 19, 'dateString' => '20250904T180000', 'message' => '20th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20240903T180000',
                'DTEND:20240903T190000',
                'RRULE:FREQ=WEEKLY;BYMONTH=9,10;BYDAY=TU,TH;UNTIL=20250904T180000Z',
            ),
            20,
            $checks
        );
    }

    public function testMonthlyWithByMonth()
    {
        // Columbus Day, the second Monday in October
        $checks = array(
            array('index' => 0, 'dateString' => '20241014', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20251013T000000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20261012T000000', 'message' => '3rd event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART;VALUE=DATE:20241014',
                'DTEND;VALUE=DATE:20241015',
                'RRULE:FREQ=MONTHLY;BYMONTH=10;BYDAY=2MO;COUNT=3',
            ),
            3,
            $checks
        );
    }

    public function testYearlyWithByMonthDay()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20001214T120000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20001221T120000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20010107T120000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20010114T120000', 'message' => '4th event: '),
            array('index' => 6, 'dateString' => '20010214T120000', 'message' => '7th event: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART:20001214T120000',
                'DTEND:20001214T130000',
                'RRULE:FREQ=YEARLY;BYMONTHDAY=7,14,21;COUNT=8',
            ),
            8,
            $checks
        );
    }

    public function testYearlyWithByMonthDayAndByDay()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20001214T120000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20001221T120000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20010607T120000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20010614T120000', 'message' => '4th event: '),
            array('index' => 6, 'dateString' => '20020214T120000', 'message' => '7th event: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART:20001214T120000',
                'DTEND:20001214T130000',
                'RRULE:FREQ=YEARLY;BYMONTHDAY=7,14,21;BYDAY=TH;COUNT=8',
            ),
            8,
            $checks
        );
    }

    public function testYearlyWithByMonthAndByMonthDay()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20001214T120000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20001221T120000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20010607T120000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20010614T120000', 'message' => '4th event: '),
            array('index' => 6, 'dateString' => '20011214T120000', 'message' => '7th event: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART:20001214T120000',
                'DTEND:20001214T130000',
                'RRULE:FREQ=YEARLY;BYMONTH=12,6;BYMONTHDAY=7,14,21;COUNT=8',
            ),
            8,
            $checks
        );
    }

    public function testCountIsOne()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20211201T090000', 'message' => '1st and only expected event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20211201T090000',
                'DTEND:20211201T100000',
                'RRULE:FREQ=DAILY;COUNT=1',
            ),
            1,
            $checks
        );
    }

    public function test5thByDayOfMonth()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20200103T090000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20200129T090000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20200429T090000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20200501T090000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20200703T090000', 'message' => '5th event: '),
            array('index' => 5, 'dateString' => '20200729T090000', 'message' => '6th event: '),
            array('index' => 6, 'dateString' => '20200930T090000', 'message' => '7th event: '),
            array('index' => 7, 'dateString' => '20201002T090000', 'message' => '8th event: '),
            array('index' => 8, 'dateString' => '20201230T090000', 'message' => '9th event: '),
            array('index' => 9, 'dateString' => '20210101T090000', 'message' => '10th and last event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20200103T090000',
                'DTEND:20200103T100000',
                'RRULE:FREQ=MONTHLY;BYDAY=5WE,-5FR;UNTIL=20210102T090000',
            ),
            10,
            $checks
        );
    }

    public function testMonthlyOnTheThirtyFirst()
    {
        // Months without a 31st are skipped
        $checks = array(
            array('index' => 0, 'dateString' => '20241031T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20241231T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20250131T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20250331T100000', 'message' => '4th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20241031T100000',
                'DTEND:20241031T110000',
                'RRULE:FREQ=MONTHLY;COUNT=4',
            ),
            4,
            $checks
        );
    }

    public function testYearlyOnLeapDay()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20160229T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20200229T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20240229T100000', 'message' => '3rd event: '),
        );

        foreach (array('', ';BYMONTH=2', ';BYMONTH=2;BYMONTHDAY=29') as $rule) {
            $this->assertVEVENT(
                'UTC',
                array(
                    'DTSTART:20160229T100000',
                    'DTEND:20160229T110000',
                    "RRULE:FREQ=YEARLY{$rule};COUNT=3",
                ),
                3,
                $checks
            );
        }
    }

    public function testYearlyOnDay366()
    {
        // Only leap years have a 366th day
        $checks = array(
            array('index' => 0, 'dateString' => '20161231T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20201231T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20241231T100000', 'message' => '3rd event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20161231T100000',
                'DTEND:20161231T110000',
                'RRULE:FREQ=YEARLY;BYYEARDAY=366;COUNT=3',
            ),
            3,
            $checks
        );
    }

    public function testYearlyByMonthOnTheThirtyFirst()
    {
        // There is no 31st June
        $checks = array(
            array('index' => 0, 'dateString' => '20200731T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20210731T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20220731T100000', 'message' => '3rd event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20200731T100000',
                'DTEND:20200731T110000',
                'RRULE:FREQ=YEARLY;BYMONTH=6,7;COUNT=3',
            ),
            3,
            $checks
        );
    }

    public function testTimeAfterTheClockSkippedIt()
    {
        // In Berlin, there was no 02:30 on 29th March 2020. In Sydney, there was none on 1st October 2023.
        $checks = array(
            array('index' => 0, 'dateString' => '20200328T023000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20200329T033000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20200330T023000', 'message' => '3rd event: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            array(
                'DTSTART;TZID=Europe/Berlin:20200328T023000',
                'DTEND;TZID=Europe/Berlin:20200328T030000',
                'RRULE:FREQ=DAILY;COUNT=3',
            ),
            3,
            $checks
        );

        $checks = array(
            array('index' => 0, 'dateString' => '20230915T023000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20231015T023000', 'message' => '2nd event: '),
        );
        $this->assertVEVENT(
            'Australia/Sydney',
            array(
                'DTSTART;TZID=Australia/Sydney:20230915T023000',
                'DTEND;TZID=Australia/Sydney:20230915T030000',
                'RRULE:FREQ=MONTHLY;COUNT=2',
            ),
            2,
            $checks
        );
    }

    public function testWeeklyWithIntervalAndWeekStartBeforeTheStartDay()
    {
        // The week starts on Tuesday, so Wednesday 4th January 2023 is in the week of Tuesday 3rd to Monday 9th
        $checks = array(
            array('index' => 0, 'dateString' => '20230104T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20230107T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20230109T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20230121T100000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20230123T100000', 'message' => '5th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20230104T100000',
                'DTEND:20230104T110000',
                'RRULE:FREQ=WEEKLY;INTERVAL=2;BYDAY=SA,MO;WKST=TU;COUNT=5',
            ),
            5,
            $checks
        );
    }

    public function testMonthlyDayMatchedTwiceIsOneEvent()
    {
        // 16 and -16 are the same day in a month of 31 days
        $checks = array(
            array('index' => 0, 'dateString' => '20230216T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20230316T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20230415T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20230416T100000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20230516T100000', 'message' => '5th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20230216T100000',
                'DTEND:20230216T110000',
                'RRULE:FREQ=MONTHLY;BYMONTHDAY=16,-16;COUNT=5',
            ),
            5,
            $checks
        );

        // 1FR and -5FR are the same day in a month with five Fridays
        $checks = array(
            array('index' => 0, 'dateString' => '20230303T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20230407T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20230505T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20230602T100000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20230707T100000', 'message' => '5th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20230303T100000',
                'DTEND:20230303T110000',
                'RRULE:FREQ=MONTHLY;BYDAY=1FR,-5FR;COUNT=5',
            ),
            5,
            $checks
        );
    }

    public function testMonthlyBySetPosInAnyOrder()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20230102T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20230131T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20230201T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20230228T100000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20230301T100000', 'message' => '5th event: '),
            array('index' => 5, 'dateString' => '20230331T100000', 'message' => '6th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20230102T100000',
                'DTEND:20230102T110000',
                'RRULE:FREQ=MONTHLY;BYDAY=MO,TU,WE,TH,FR;BYSETPOS=-1,1;COUNT=6',
            ),
            6,
            $checks
        );
    }

    public function testMonthlyBySetPosMatchingTheSameDayTwice()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20230123T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20230130T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20230227T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20230327T100000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20230424T100000', 'message' => '5th event: '),
            array('index' => 5, 'dateString' => '20230522T100000', 'message' => '6th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20230123T100000',
                'DTEND:20230123T110000',
                'RRULE:FREQ=MONTHLY;BYDAY=MO;BYSETPOS=4,-1;COUNT=6',
            ),
            6,
            $checks
        );
    }

    public function testMonthlyBySetPosWithByDayAndByMonthDay()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20230113T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20230217T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20230317T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20230414T100000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20230513T100000', 'message' => '5th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20230113T100000',
                'DTEND:20230113T110000',
                'RRULE:FREQ=MONTHLY;BYDAY=FR,SA;BYMONTHDAY=13,14,15,16,17,18,19;BYSETPOS=1;COUNT=5',
            ),
            5,
            $checks
        );
    }

    public function testYearlyBySetPosInAnyOrder()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20230102T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20231225T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20240101T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20241230T100000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20250106T100000', 'message' => '5th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20230102T100000',
                'DTEND:20230102T110000',
                'RRULE:FREQ=YEARLY;BYDAY=MO;BYSETPOS=-1,1;COUNT=5',
            ),
            5,
            $checks
        );
    }

    public function testYearlyByWeekNoAroundNewYear()
    {
        // Week 1 of 2019, of 2020 and of 2025 starts in the December before
        $checks = array(
            array('index' => 0, 'dateString' => '20180101T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20181231T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20191230T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20210104T100000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20220103T100000', 'message' => '5th event: '),
            array('index' => 5, 'dateString' => '20230102T100000', 'message' => '6th event: '),
            array('index' => 6, 'dateString' => '20240101T100000', 'message' => '7th event: '),
            array('index' => 7, 'dateString' => '20241230T100000', 'message' => '8th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20180101T100000',
                'DTEND:20180101T110000',
                'RRULE:FREQ=YEARLY;BYWEEKNO=1;BYDAY=MO;COUNT=8',
            ),
            8,
            $checks
        );
    }

    public function testYearlyByWeekNoOfTheYearBefore()
    {
        // The 1st January 2021 is in week 53 of 2020, and the 1st January 2022 in week 52 of 2021
        $checks = array(
            array('index' => 0, 'dateString' => '20201231T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20210101T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20211231T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20221230T100000', 'message' => '4th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20201231T100000',
                'DTEND:20201231T110000',
                'RRULE:FREQ=YEARLY;BYWEEKNO=-1;BYDAY=FR;COUNT=4',
            ),
            4,
            $checks
        );
    }

    public function testYearlyByWeekNoWithWeekStart()
    {
        // With weeks that start on a Sunday, the first one of 2021 starts on the 3rd January
        $checks = array(
            array('index' => 0, 'dateString' => '20210103T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20220102T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20230101T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20231231T100000', 'message' => '4th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20210103T100000',
                'DTEND:20210103T110000',
                'RRULE:FREQ=YEARLY;WKST=SU;BYWEEKNO=1;BYDAY=SU;COUNT=4',
            ),
            4,
            $checks
        );
    }

    public function testYearlyByMonthAndByWeekNo()
    {
        // Only the days of week 9 in March
        $checks = array(
            array('index' => 0, 'dateString' => '20210301T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20210307T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20220306T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20230305T100000', 'message' => '4th event: '),
            array('index' => 4, 'dateString' => '20240303T100000', 'message' => '5th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20210301T100000',
                'DTEND:20210301T110000',
                'RRULE:FREQ=YEARLY;BYMONTH=3;BYWEEKNO=9;BYDAY=MO,SU;COUNT=5',
            ),
            5,
            $checks
        );
    }

    public function testYearlyByMonthAndByYearDay()
    {
        // The first and the last day of the year
        $checks = array(
            array('index' => 0, 'dateString' => '20211231T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20220101T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20221231T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20230101T100000', 'message' => '4th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20211231T100000',
                'DTEND:20211231T110000',
                'RRULE:FREQ=YEARLY;BYMONTH=1,12;BYYEARDAY=1,-1;COUNT=4',
            ),
            4,
            $checks
        );
    }

    public function testYearlyByYearDayAndByMonthDay()
    {
        // Day 60 is the 29th February in leap years, and the 1st March in other years
        $checks = array(
            array('index' => 0, 'dateString' => '20190301T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20210301T100000', 'message' => '2nd event: '),
            array('index' => 2, 'dateString' => '20220301T100000', 'message' => '3rd event: '),
            array('index' => 3, 'dateString' => '20230301T100000', 'message' => '4th event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20190301T100000',
                'DTEND:20190301T110000',
                'RRULE:FREQ=YEARLY;BYYEARDAY=60;BYMONTHDAY=1;COUNT=4',
            ),
            4,
            $checks
        );
    }

    public function testYearlyByMonthWithoutAFifthWeekday()
    {
        // September 2021 and 2022 have five Thursdays, September 2023 and 2024 have four
        $checks = array(
            array('index' => 0, 'dateString' => '20210930T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20220929T100000', 'message' => '2nd event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20210930T100000',
                'DTEND:20210930T110000',
                'RRULE:FREQ=YEARLY;BYMONTH=9;BYDAY=5TH;UNTIL=20241231T100000',
            ),
            2,
            $checks
        );
    }

    public function testYearlyWithoutAFiftyThirdWeekday()
    {
        // Few years have 53 Mondays
        $checks = array(
            array('index' => 0, 'dateString' => '20181231T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20241230T100000', 'message' => '2nd event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20181231T100000',
                'DTEND:20181231T110000',
                'RRULE:FREQ=YEARLY;BYDAY=53MO;UNTIL=20250101T100000',
            ),
            2,
            $checks
        );
    }

    public function testYearlyByMonthAndByDayAndByMonthDay()
    {
        // The last Tuesday of August, if it is the 31st
        $checks = array(
            array('index' => 0, 'dateString' => '20200825T100000', 'message' => '1st event: '),
            array('index' => 1, 'dateString' => '20210831T100000', 'message' => '2nd event: '),
        );
        $this->assertVEVENT(
            'UTC',
            array(
                'DTSTART:20200825T100000',
                'DTEND:20200825T110000',
                'RRULE:FREQ=YEARLY;BYMONTH=8;BYDAY=-1TU;BYMONTHDAY=31;UNTIL=20241231T100000',
            ),
            2,
            $checks
        );
    }

    public function testOutlookMidnightRecurrenceIdSuppressesOriginal()
    {
        $ical = new ICal(false, $this->getOptions('UTC'));
        $ical->initString(implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:outlook-issue-344',
            'SUMMARY:Original event',
            'DTSTART;TZID=W. Europe Standard Time:20240106T110000',
            'DTEND;TZID=W. Europe Standard Time:20240106T154500',
            'RRULE:FREQ=WEEKLY;UNTIL=20251227T100000Z;INTERVAL=1;BYDAY=SA;WKST=MO',
            'END:VEVENT',
            'BEGIN:VEVENT',
            'UID:outlook-issue-344',
            'SUMMARY:Recurrent event',
            'DTSTART;TZID=W. Europe Standard Time:20250104T110000',
            'DTEND;TZID=W. Europe Standard Time:20250104T154500',
            'RECURRENCE-ID;TZID=W. Europe Standard Time:20250104T000000',
            'END:VEVENT',
            'END:VCALENDAR',
        )));

        $events = $ical->eventsFromRange('2025-01-01 00:00:00', '2025-01-10 23:59:59');

        $this->assertCount(1, $events);
        $this->assertSame('Recurrent event', $events[0]->summary);
        $this->assertSame('20250104T000000', $events[0]->recurrence_id);
    }

    public function testMidnightAndDateOnlyRecurrenceIdOverrides()
    {
        $cases = array(
            array('RECURRENCE-ID;TZID=W. Europe Standard Time:20240106T000000', '20240106T140000', 3, array('20240106T140000', '20240113T110000', '20240120T110000')),
            array('RECURRENCE-ID;VALUE=DATE:20240113', '20240113T140000', 3, array('20240106T110000', '20240113T140000', '20240120T110000')),
            array('RECURRENCE-ID;TZID=W. Europe Standard Time:20240113T150000', '20240113T160000', 4, array('20240106T110000', '20240113T110000', '20240113T160000', '20240120T110000')),
        );

        foreach ($cases as $case) {
            $ical = new ICal(false, $this->getOptions('UTC'));
            $ical->initString(implode(PHP_EOL, array(
                'BEGIN:VCALENDAR',
                'VERSION:2.0',
                'BEGIN:VEVENT',
                'UID:recurrence-date-override',
                'SUMMARY:Master',
                'DTSTART;TZID=W. Europe Standard Time:20240106T110000',
                'DTEND;TZID=W. Europe Standard Time:20240106T120000',
                'RRULE:FREQ=WEEKLY;COUNT=3',
                'END:VEVENT',
                'BEGIN:VEVENT',
                'UID:recurrence-date-override',
                'SUMMARY:Override',
                'DTSTART;TZID=W. Europe Standard Time:' . $case[1],
                'DURATION:PT1H',
                $case[0],
                'END:VEVENT',
                'END:VCALENDAR',
            )));

            $starts = array_map(function ($event) {
                return $event->dtstart;
            }, $ical->sortEventsWithOrder($ical->events()));

            $this->assertSame($case[3], $starts);
            $this->assertSame($case[2], $ical->eventCount);
        }
    }

    public function testExactRecurrenceIdDoesNotAlsoSuppressByDate()
    {
        $ical = new ICal(false, $this->getOptions('UTC'));
        $ical->initString(implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:exact-override',
            'DTSTART;TZID=America/New_York:20240112T190000',
            'RRULE:FREQ=DAILY;COUNT=4',
            'END:VEVENT',
            'BEGIN:VEVENT',
            'UID:exact-override',
            'DTSTART;TZID=America/New_York:20240113T210000',
            'RECURRENCE-ID;TZID=UTC:20240114T000000',
            'END:VEVENT',
            'END:VCALENDAR',
        )));

        $starts = array_map(function ($event) {
            return $event->dtstart;
        }, $ical->sortEventsWithOrder($ical->events()));

        $this->assertSame(array('20240112T190000', '20240113T210000', '20240114T190000', '20240115T190000'), $starts);
    }

    /**
     * @dataProvider provideOverriddenOccurrences
     */
    public function testOverriddenOccurrenceDoesNotInheritFromSeries($recurrenceId, $dtstart, $expectedEnd)
    {
        $ical = new ICal(false, $this->getOptions('UTC'));
        $ical->initString(implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:meeting',
            'DTSTART:20250106T090000Z',
            'DTEND:20250106T100000Z',
            'RRULE:FREQ=WEEKLY;COUNT=2',
            'SUMMARY:Meeting',
            'LOCATION:Room 1',
            'ATTENDEE;CN=Ann:mailto:ann@example.com',
            'ATTENDEE;CN=Bob:mailto:bob@example.com',
            'END:VEVENT',
            'BEGIN:VEVENT',
            'UID:meeting',
            "RECURRENCE-ID:{$recurrenceId}",
            "DTSTART:{$dtstart}",
            'DURATION:PT30M',
            'SUMMARY:Call with Bob',
            'LOCATION:',
            'ATTENDEE;CN=Bob:mailto:bob@example.com',
            'END:VEVENT',
            'END:VCALENDAR',
        )));

        $events = array();
        foreach ($ical->events() as $event) {
            $events[$event->summary] = $event;
        }

        $this->assertCount(2, $events);

        $this->assertSame('Room 1', $events['Meeting']->location);
        $this->assertCount(4, $events['Meeting']->attendee_array);

        $this->assertSame($dtstart, $events['Call with Bob']->dtstart);
        $this->assertSame($expectedEnd, $events['Call with Bob']->dtend_tz);
        $this->assertNull($events['Call with Bob']->location);
        $this->assertSame(array(array('CN' => 'Bob'), 'mailto:bob@example.com'), $events['Call with Bob']->attendee_array);
    }

    public static function provideOverriddenOccurrences()
    {
        return array(
            'First occurrence'  => array('20250106T090000Z', '20250106T140000Z', '20250106T143000'),
            'Second occurrence' => array('20250113T090000Z', '20250113T140000Z', '20250113T143000'),
        );
    }

    public function testHourlyRecurrencesRespectUntilAndTimeZone()
    {
        $ical = new ICal(false, array('maxSubDailyOccurrences' => 10));
        $ical->initString(implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:hourly',
            'DTSTART;TZID=America/New_York:19970902T090000',
            'DTEND;TZID=America/New_York:19970902T093000',
            'RRULE:FREQ=HOURLY;INTERVAL=3;UNTIL=19970902T190000Z',
            'END:VEVENT',
            'END:VCALENDAR',
        )));

        $events = $ical->events();
        $this->assertCount(3, $events);
        $this->assertSame('19970902T120000', $events[1]->dtstart);
        $this->assertSame('19970902T150000', $events[2]->dtstart);
        $this->assertSame('19970902T153000', $events[2]->dtend);
        $this->assertSame('America/New_York', $events[2]->dtstart_array[0]['TZID']);
    }

    public function testMinutelyRecurrencesCountExcludedInstances()
    {
        $ical = new ICal(false, array('maxSubDailyOccurrences' => 8));
        $ical->initString(implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:minutely',
            'DTSTART:19970902T230000Z',
            'RRULE:FREQ=MINUTELY;INTERVAL=90;COUNT=4',
            'EXDATE:19970903T003000Z',
            'END:VEVENT',
            'END:VCALENDAR',
        )));

        $events = $ical->events();
        $this->assertCount(3, $events);
        $this->assertSame('19970903T020000Z', $events[1]->dtstart);
        $this->assertSame('19970903T033000Z', $events[2]->dtstart);
    }

    public function testSecondlyRecurrencesHaveAPerEventLimit()
    {
        $ical = new ICal(false, array('maxSubDailyOccurrences' => 3));
        $ical->initString(implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:seconds',
            'DTSTART:19970902T235959Z',
            'RRULE:FREQ=SECONDLY',
            'END:VEVENT',
            'END:VCALENDAR',
        )));

        $events = $ical->events();
        $this->assertCount(3, $events);
        $this->assertSame('19970903T000000Z', $events[1]->dtstart);
        $this->assertSame('19970903T000001Z', $events[2]->dtstart);
    }

    public function testSubDailyExpansionRequiresAnIntegerLimit()
    {
        foreach (array('3', 3.5, true, null, -1, 0, 1) as $limit) {
            $ical = new ICal(false, array('maxSubDailyOccurrences' => $limit));
            $ical->initString(implode(PHP_EOL, array(
                'BEGIN:VCALENDAR',
                'VERSION:2.0',
                'BEGIN:VEVENT',
                'UID:invalid-limit',
                'DTSTART:19970902T090000Z',
                'RRULE:FREQ=SECONDLY;COUNT=3',
                'END:VEVENT',
                'END:VCALENDAR',
            )));

            $this->assertCount(1, $ical->events());
        }
    }

    public function testUnsupportedSubDailyRulesKeepOnlyTheInitialEvent()
    {
        foreach (array(
            array('19970902', 'FREQ=HOURLY'),
            array('19970902T090000Z', 'FREQ=MINUTELY;BYHOUR=10'),
            array('19970902T090000Z', 'FREQ=SECONDLY;INTERVAL=0'),
        ) as $rule) {
            $ical = new ICal(false, array('maxSubDailyOccurrences' => 3));
            $ical->initString(implode(PHP_EOL, array(
                'BEGIN:VCALENDAR',
                'VERSION:2.0',
                'BEGIN:VEVENT',
                'UID:unsupported',
                'DTSTART:' . $rule[0],
                'RRULE:' . $rule[1],
                'END:VEVENT',
                'END:VCALENDAR',
            )));

            $this->assertCount(1, $ical->events());
            $this->assertSame($rule[0], $ical->events()[0]->dtstart);
        }
    }

    public function testUnsupportedFrequencyDoesNotPreventOtherRecurrences()
    {
        $ical = new ICal(false, $this->getOptions('UTC'));
        $ical->initString(implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:hourly',
            'DTSTART:19970902T090000Z',
            'RRULE:FREQ=HOURLY;INTERVAL=3;UNTIL=19970902T170000Z',
            'END:VEVENT',
            'BEGIN:VEVENT',
            'UID:minutely',
            'DTSTART:19970902T100000Z',
            'RRULE:FREQ=MINUTELY;COUNT=2',
            'EXDATE:19970902T100000Z',
            'END:VEVENT',
            'BEGIN:VEVENT',
            'UID:daily',
            'DTSTART:19970902T120000Z',
            'RRULE:FREQ=DAILY;COUNT=2',
            'END:VEVENT',
            'END:VCALENDAR',
        )));

        $starts = array_map(function ($event) {
            return $event->dtstart;
        }, $ical->sortEventsWithOrder($ical->events()));

        $this->assertSame(array('19970902T090000Z', '19970902T120000Z', '19970903T120000Z'), $starts);
        $this->assertSame(3, $ical->eventCount);
    }

    /**
     * @dataProvider provideRecurringDurationsAcrossClockChange
     */
    public function testRecurringDurationAcrossClockChange($dtstart, $duration, $calendarTimeZone, $expectedStarts, $expectedEnds, $expectedElapsed)
    {
        date_default_timezone_set('UTC');

        $ical = new ICal(false, $this->getOptions($calendarTimeZone));
        $ical->initString(implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'X-WR-TIMEZONE:' . $calendarTimeZone,
            'BEGIN:VEVENT',
            'UID:recurring-duration-dst',
            'SUMMARY:Recurring duration across DST',
            $dtstart,
            $duration,
            'RRULE:FREQ=DAILY;COUNT=3',
            'END:VEVENT',
            'END:VCALENDAR',
        )));

        $events = $ical->sortEventsWithOrder($ical->events());

        $this->assertCount(3, $events);
        $this->assertSame($expectedStarts, array_map(function ($event) {
            return $event->dtstart_tz;
        }, $events));
        $this->assertSame($expectedEnds, array_map(function ($event) {
            return $event->dtend_tz;
        }, $events));

        for ($i = 1; $i < count($events); $i++) {
            $this->assertSame($expectedElapsed[$i - 1], $events[$i]->dtend_array[2] - $events[$i]->dtstart_array[2]);
        }
    }

    public static function provideRecurringDurationsAcrossClockChange()
    {
        return array(
            'Hours across the start of DST' => array(
                'DTSTART;TZID=America/New_York:20250308T003000',
                'DURATION:PT4H',
                'America/New_York',
                array('20250308T003000', '20250309T003000', '20250310T003000'),
                array('20250308T043000', '20250309T053000', '20250310T043000'),
                array(14400, 14400),
            ),
            'Hours across the end of DST' => array(
                'DTSTART;TZID=America/New_York:20251101T003000',
                'DURATION:PT4H',
                'America/New_York',
                array('20251101T003000', '20251102T003000', '20251103T003000'),
                array('20251101T043000', '20251102T033000', '20251103T043000'),
                array(14400, 14400),
            ),
            'Day across the start of DST' => array(
                'DTSTART;TZID=America/New_York:20250308T120000',
                'DURATION:P1D',
                'America/New_York',
                array('20250308T120000', '20250309T120000', '20250310T120000'),
                array('20250309T120000', '20250310T120000', '20250311T120000'),
                array(86400, 86400),
            ),
            'Day and hours across the start of DST' => array(
                'DTSTART;TZID=America/New_York:20250308T003000',
                'DURATION:P1DT4H',
                'America/New_York',
                array('20250308T003000', '20250309T003000', '20250310T003000'),
                array('20250309T053000', '20250310T043000', '20250311T043000'),
                array(97200, 100800),
            ),
            'Hours across the start of DST, other calendar time zone' => array(
                'DTSTART;TZID=America/New_York:20250308T003000',
                'DURATION:PT4H',
                'Europe/Berlin',
                array('20250308T063000', '20250309T063000', '20250310T053000'),
                array('20250308T103000', '20250309T103000', '20250310T093000'),
                array(14400, 14400),
            ),
        );
    }

    /**
     * @dataProvider provideRecurringFullDaysAcrossClockChange
     */
    public function testRecurringFullDaysAcrossClockChange($dtstart, $dtend, $rrule, $expectedEnds)
    {
        date_default_timezone_set('Europe/Berlin');

        $ical = new ICal(false, $this->getOptions('Europe/Berlin'));
        $ical->initString(implode(PHP_EOL, array_merge(
            $this->getIcalHeader(),
            $this->formatIcalEvent(array(
                "DTSTART;VALUE=DATE:{$dtstart}",
                "DTEND;VALUE=DATE:{$dtend}",
                $rrule,
            )),
            $this->getIcalFooter()
        )));

        $this->assertSame($expectedEnds, array_map(function ($event) {
            return $event->dtend_tz;
        }, $ical->events()));
    }

    public static function provideRecurringFullDaysAcrossClockChange()
    {
        return array(
            'First event on the day DST starts' => array(
                '20250330', '20250331', 'RRULE:FREQ=WEEKLY;COUNT=3',
                array('20250331T000000', '20250407T000000', '20250414T000000'),
            ),
            'First event on the day DST ends' => array(
                '20251026', '20251027', 'RRULE:FREQ=YEARLY;COUNT=2',
                array('20251027T000000', '20261027T000000'),
            ),
            'First event of a week in which DST starts' => array(
                '20250324', '20250331', 'RRULE:FREQ=WEEKLY;INTERVAL=4;COUNT=3',
                array('20250331T000000', '20250428T000000', '20250526T000000'),
            ),
            'Later event across the start of DST' => array(
                '20250321', '20250324', 'RRULE:FREQ=WEEKLY;COUNT=3',
                array('20250324T000000', '20250331T000000', '20250407T000000'),
            ),
        );
    }

    /**
     * @dataProvider provideSeveralCalendars
     */
    public function testRecurrencesInSeveralCalendars(array $firstCalendarEvents, array $secondCalendarEvents, array $expectedEvents, array $options = array())
    {
        date_default_timezone_set('UTC');

        $ical = new ICal(array(
            array_merge($this->getIcalHeader(), $firstCalendarEvents, $this->getIcalFooter()),
            array_merge($this->getIcalHeader(), $secondCalendarEvents, $this->getIcalFooter()),
        ), $options + $this->getOptions('UTC'));

        $this->assertSame($expectedEvents, array_map(function ($event) {
            return "{$event->dtstart} {$event->summary}";
        }, $ical->sortEventsWithOrder($ical->events())));
        $this->assertSame(count($expectedEvents), $ical->eventCount);
    }

    public static function provideSeveralCalendars()
    {
        $meeting = array(
            'BEGIN:VEVENT',
            'UID:meeting',
            'DTSTART:20250106T090000Z',
            'DTEND:20250106T100000Z',
            'RRULE:FREQ=WEEKLY;COUNT=3',
            'SUMMARY:Meeting',
            'END:VEVENT',
        );
        $meetingWithoutFirst = array_merge(array_slice($meeting, 0, -1), array('EXDATE:20250106T090000Z', 'END:VEVENT'));
        $movedMeeting        = array(
            'BEGIN:VEVENT',
            'UID:meeting',
            'RECURRENCE-ID:20250113T090000Z',
            'DTSTART:20250114T090000Z',
            'DTEND:20250114T100000Z',
            'SUMMARY:Moved meeting',
            'END:VEVENT',
        );
        $lunch = array(
            'BEGIN:VEVENT',
            'UID:lunch',
            'DTSTART:20250110T120000Z',
            'DTEND:20250110T130000Z',
            'SUMMARY:Lunch',
            'END:VEVENT',
        );

        return array(
            'Recurring event in the first calendar' => array(
                $meeting,
                $lunch,
                array('20250106T090000Z Meeting', '20250110T120000Z Lunch', '20250113T090000Z Meeting', '20250120T090000Z Meeting'),
            ),
            'Recurring event in the second calendar' => array(
                $lunch,
                $meeting,
                array('20250106T090000Z Meeting', '20250110T120000Z Lunch', '20250113T090000Z Meeting', '20250120T090000Z Meeting'),
            ),
            'Second calendar without events' => array(
                $meeting,
                array(),
                array('20250106T090000Z Meeting', '20250113T090000Z Meeting', '20250120T090000Z Meeting'),
            ),
            'First occurrence excluded in the first calendar' => array(
                $meetingWithoutFirst,
                $lunch,
                array('20250110T120000Z Lunch', '20250113T090000Z Meeting', '20250120T090000Z Meeting'),
            ),
            'Same event in both calendars, moved in the first' => array(
                array_merge($meeting, $movedMeeting),
                $meeting,
                array(
                    '20250106T090000Z Meeting',
                    '20250106T090000Z Meeting',
                    '20250113T090000Z Meeting',
                    '20250114T090000Z Moved meeting',
                    '20250120T090000Z Meeting',
                    '20250120T090000Z Meeting',
                ),
            ),
            'Events of the last 100 years' => array(
                $meeting,
                $lunch,
                array('20250106T090000Z Meeting', '20250110T120000Z Lunch', '20250113T090000Z Meeting', '20250120T090000Z Meeting'),
                array('filterDaysBefore' => 36500),
            ),
            'Without recurrences' => array(
                $meeting,
                $lunch,
                array('20250106T090000Z Meeting', '20250110T120000Z Lunch'),
                array('skipRecurrence' => true),
            ),
        );
    }

    public function assertVEVENT($defaultTimeZone, $veventParts, $count, $checks)
    {
        $options = $this->getOptions($defaultTimeZone);

        $testIcal  = implode(PHP_EOL, $this->getIcalHeader());
        $testIcal .= PHP_EOL;
        $testIcal .= implode(PHP_EOL, $this->formatIcalEvent($veventParts));
        $testIcal .= PHP_EOL;
        $testIcal .= implode(PHP_EOL, $this->getIcalFooter());

        $ical = new ICal(false, $options);
        $ical->initString($testIcal);

        $events = $ical->events();

        $this->assertCount($count, $events);

        foreach ($checks as $check) {
            $this->assertEvent($events[$check['index']], $check['dateString'], $check['message'], isset($check['timezone']) ? $check['timezone'] : $defaultTimeZone);
        }
    }

    public function assertEventFile($defaultTimeZone, $file, $count, $checks)
    {
        $options = $this->getOptions($defaultTimeZone);

        $ical = new ICal($file, $options);

        $events = $ical->events();

        $this->assertCount($count, $events);

        $events = $ical->sortEventsWithOrder($events);

        foreach ($checks as $check) {
            $this->assertEvent($events[$check['index']], $check['dateString'], $check['message'], isset($check['timezone']) ? $check['timezone'] : $defaultTimeZone);
        }
    }

    public function assertEvent($event, $expectedDateString, $message, $timeZone = null)
    {
        if (!is_null($timeZone)) {
            date_default_timezone_set($timeZone);
        }

        $expectedTimeStamp = strtotime($expectedDateString);

        $this->assertSame($expectedTimeStamp, $event->dtstart_array[2], $message . 'timestamp mismatch (expected ' . $expectedDateString . ' vs actual ' . $event->dtstart . ')');
        $this->assertSame($expectedDateString, $event->dtstart, $message . 'dtstart mismatch (timestamp is okay)');
    }

    public function getOptions($defaultTimeZone)
    {
        $options = array(
            'defaultSpan'                 => 2,                // Default value
            'defaultTimeZone'             => $defaultTimeZone, // Default value: UTC
            'defaultWeekStart'            => 'MO',             // Default value
            'disableCharacterReplacement' => false,            // Default value
            'filterDaysAfter'             => null,             // Default value
            'filterDaysBefore'            => null,             // Default value
            'httpUserAgent'               => null,             // Default value
            'skipRecurrence'              => false,            // Default value
        );

        return $options;
    }

    public function formatIcalEvent($veventParts)
    {
        return array_merge(
            array(
                'BEGIN:VEVENT',
                'CREATED:' . gmdate('Ymd\THis\Z'),
                'UID:M2CD-1-1-5FB000FB-BBE4-4F3F-9E7E-217F1FF97209',
            ),
            $veventParts,
            array(
                'SUMMARY:test',
                'LAST-MODIFIED:' . gmdate('Ymd\THis\Z', filemtime(__FILE__)),
                'END:VEVENT',
            )
        );
    }

    public function getIcalHeader()
    {
        return array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Google Inc//Google Calendar 70.9054//EN',
            'X-WR-CALNAME:Private',
            'X-APPLE-CALENDAR-COLOR:#FF2968',
            'X-WR-CALDESC:',
        );
    }

    public function getIcalFooter()
    {
        return array('END:VCALENDAR');
    }
}
