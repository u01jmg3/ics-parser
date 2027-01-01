<?php

use ICal\ICal;
use PHPUnit\Framework\TestCase;

class SingleEventsTest extends TestCase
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

    public function testFullDayTimeZoneBerlin()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20000301', 'message' => '1st event, CET: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            'DTSTART;VALUE=DATE:20000301',
            'DTEND;VALUE=DATE:20000302',
            1,
            $checks
        );
    }

    public function testSeveralFullDaysTimeZoneBerlin()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20000301', 'message' => '1st event, CET: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            'DTSTART;VALUE=DATE:20000301',
            'DTEND;VALUE=DATE:20000304',
            1,
            $checks
        );
    }

    public function testNonexistentDateDoesNotProduceEventsInMarch()
    {
        $ical = new ICal();
        $ical->initString(implode(PHP_EOL, array_merge(
            $this->getIcalHeader(),
            $this->formatIcalEvent('DTSTART:20260230T100000Z', 'DTEND:20260230T110000Z'),
            $this->formatIcalEvent('DTSTART;VALUE=DATE:20260229', 'RRULE:FREQ=DAILY;COUNT=2'),
            $this->formatIcalEvent('DTSTART;VALUE=DATE:20240229', 'DTEND;VALUE=DATE:20240301'),
            $this->getIcalFooter()
        )));

        $this->assertSame(1, $ical->eventCount);
        $this->assertSame('20240229', $ical->events()[0]->dtstart);
    }

    public function testInvalidEndDoesNotDiscardAValidStart()
    {
        $ical = new ICal();
        $ical->initString(implode(PHP_EOL, array_merge(
            $this->getIcalHeader(),
            $this->formatIcalEvent('DTSTART:20260228T100000Z', 'DTEND:20260230T110000Z'),
            $this->getIcalFooter()
        )));

        $event = $ical->events()[0];
        $this->assertSame('20260228T100000Z', $event->dtstart);
        $this->assertSame($event->dtstart_tz, $event->dtend_tz);
    }

    public function testInvalidRecurrenceIdDoesNotMoveTheFirstOccurrence()
    {
        $ical = new ICal();
        $ical->initString(implode(PHP_EOL, array_merge(
            $this->getIcalHeader(),
            $this->formatIcalEvent('DTSTART:20260302T100000Z', 'RRULE:FREQ=DAILY;COUNT=2'),
            $this->formatIcalEvent('DTSTART:20260306T120000Z', 'RECURRENCE-ID:20260230T100000Z'),
            $this->getIcalFooter()
        )));

        $events = $ical->events();
        $this->assertCount(2, $events);
        $this->assertSame('20260302T100000Z', $events[0]->dtstart);
        $this->assertSame('20260303T100000Z', $events[1]->dtstart);
    }

    public function testInvalidUntilDoesNotExtendRecurrence()
    {
        $this->assertVEVENT('UTC', 'DTSTART:20260228', 'RRULE:FREQ=DAILY;UNTIL=20260230', 1, array());
    }

    public function testDateAndTimeOverflow()
    {
        $ical = new ICal();

        foreach (array('00000230', '20260230', '20261301', '20260132', '20260101T240000', '20260101T126000Z', '20260101T100061') as $date) {
            $this->assertFalse($ical->isValidDate($date));
            $this->assertFalse($ical->iCalDateToDateTime($date));
            $this->assertFalse($ical->iCalDateToDateTime($date, true));
        }

        $this->assertTrue($ical->isValidDate('00000229'));
        $this->assertTrue($ical->isValidDate('20161231T235960Z'));
    }

    public function testEventTimeZoneUTC()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20180626T070000Z', 'message' => '1st event, UTC: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            'DTSTART:20180626T070000Z',
            'DTEND:20180626T110000Z',
            1,
            $checks
        );
    }

    public function testEventTimeZoneBerlin()
    {
        $checks = array(
            array('index' => 0, 'dateString' => '20180626T070000', 'message' => '1st event, CEST: '),
        );
        $this->assertVEVENT(
            'Europe/Berlin',
            'DTSTART:20180626T070000',
            'DTEND:20180626T110000',
            1,
            $checks
        );
    }

    /**
     * @dataProvider provideDurations
     */
    public function testDurationEndsInTimeZoneOfStart($dtstart, $duration, $calendarTimeZone, $expectedStart, $expectedEnd)
    {
        $testIcal = implode(PHP_EOL, array_merge(
            $this->getIcalHeader(),
            array('X-WR-TIMEZONE:' . $calendarTimeZone),
            $this->formatIcalEvent($dtstart, $duration),
            $this->getIcalFooter()
        ));

        date_default_timezone_set('UTC');

        $ical = new ICal(false, $this->getOptions('Europe/Berlin'));
        $ical->initString($testIcal);

        $events = $ical->events();

        $this->assertCount(1, $events);
        $this->assertSame($expectedStart, $events[0]->dtstart_tz);
        $this->assertSame($expectedEnd, $events[0]->dtend_tz);
    }

    public static function provideDurations()
    {
        return array(
            'TZID, same calendar time zone' => array(
                'DTSTART;TZID=America/New_York:20250610T180000', 'DURATION:PT1H', 'America/New_York', '20250610T180000', '20250610T190000',
            ),
            'TZID, other calendar time zone' => array(
                'DTSTART;TZID=America/New_York:20250610T180000', 'DURATION:PT1H', 'Europe/London', '20250610T230000', '20250611T000000',
            ),
            'Windows TZID' => array(
                'DTSTART;TZID=Eastern Standard Time:20250610T180000', 'DURATION:PT1H', 'America/New_York', '20250610T180000', '20250610T190000',
            ),
            'Floating time, default time zone' => array(
                'DTSTART:20250610T180000', 'DURATION:PT1H', 'Europe/Berlin', '20250610T180000', '20250610T190000',
            ),
            'All-day event' => array(
                'DTSTART;VALUE=DATE:20250610', 'DURATION:P1D', 'Europe/Berlin', '20250610T000000', '20250611T000000',
            ),
            'UTC' => array(
                'DTSTART:20250610T180000Z', 'DURATION:PT1H', 'Europe/Berlin', '20250610T200000', '20250610T210000',
            ),
            // RFC 5545 3.3.6: a day keeps the local time, hours are exact
            'Day across a clock change' => array(
                'DTSTART;TZID=America/New_York:20250308T120000', 'DURATION:P1D', 'America/New_York', '20250308T120000', '20250309T120000',
            ),
            'Hours across the start of DST' => array(
                'DTSTART;TZID=America/New_York:20250309T003000', 'DURATION:PT4H', 'America/New_York', '20250309T003000', '20250309T053000',
            ),
            'Hours across the end of DST' => array(
                'DTSTART;TZID=America/New_York:20251102T003000', 'DURATION:PT4H', 'America/New_York', '20251102T003000', '20251102T033000',
            ),
            // RFC 5545 3.3.6 allows a leading plus sign
            'Leading plus sign' => array(
                'DTSTART:20250610T180000Z', 'DURATION:+PT1H', 'Europe/Berlin', '20250610T200000', '20250610T210000',
            ),
            'Leading plus sign, days' => array(
                'DTSTART;VALUE=DATE:20250610', 'DURATION:+P2D', 'Europe/Berlin', '20250610T000000', '20250612T000000',
            ),
        );
    }

    public function testICalDateWithTimeZoneDurationFallsBackToDtstartWithoutFullArray()
    {
        date_default_timezone_set('UTC');

        $ical = new ICal(false, $this->getOptions('UTC'));

        $withoutArray = array(
            'DTSTART'        => '20250309T003000Z',
            'DURATION'       => 'PT4H',
            'DURATION_array' => array(array(), 'PT4H', new \DateInterval('PT4H')),
        );
        $this->assertSame('20250309T043000', $ical->iCalDateWithTimeZone($withoutArray, 'DURATION'));

        $withoutIndexThree = array(
            'DTSTART'        => '20250309T003000Z',
            'DTSTART_array'  => array(array(), '20250309T003000Z', 1741480200),
            'DURATION'       => 'PT4H',
            'DURATION_array' => array(array(), 'PT4H', new \DateInterval('PT4H')),
        );
        $this->assertSame('20250309T043000', $ical->iCalDateWithTimeZone($withoutIndexThree, 'DURATION'));

        $icalNewYork = new ICal(false, $this->getOptions('America/New_York'));
        $withFullArray = array(
            'DTSTART'        => '20250309T003000',
            'DTSTART_array'  => array(array('TZID' => 'America/New_York'), '20250309T003000', 1741498200, 'TZID=America/New_York:20250309T003000'),
            'DURATION'       => 'PT4H',
            'DURATION_array' => array(array(), 'PT4H', new \DateInterval('PT4H')),
        );
        $this->assertSame('20250309T053000', $icalNewYork->iCalDateWithTimeZone($withFullArray, 'DURATION'));
    }

    public function testFreeBusyPeriodList()
    {
        $testIcal = implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VFREEBUSY',
            'FREEBUSY;FBTYPE=BUSY:19970308T160000Z/PT8H30M,19970308T230000Z/19970309T000000Z',
            'END:VFREEBUSY',
            'END:VCALENDAR',
        ));

        $ical = new ICal(false, $this->getOptions('UTC'));
        $ical->initString($testIcal);

        $freeBusy = $ical->freeBusyEvents();

        $this->assertSame(
            array(
                array('FBTYPE' => 'BUSY'),
                array('19970308T160000Z', 'PT8H30M'),
                array('19970308T230000Z', '19970309T000000Z'),
            ),
            $freeBusy[0]['FREEBUSY'][0]
        );
    }

    public function testInvalidDurationDoesNotStopTheCalendarLoading()
    {
        $testIcal = implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:invalid-duration',
            'DTSTART:20250610T180000Z',
            'DURATION:-PT1H',
            'SUMMARY:Invalid duration',
            'END:VEVENT',
            'BEGIN:VEVENT',
            'UID:valid-event',
            'DTSTART:20250611T180000Z',
            'DTEND:20250611T190000Z',
            'SUMMARY:Valid event',
            'END:VEVENT',
            'END:VCALENDAR',
        ));

        $ical = new ICal(false, $this->getOptions('UTC'));
        $ical->initString($testIcal);

        $events = $ical->events();

        $this->assertCount(2, $events);
        $this->assertSame('Invalid duration', $events[0]->summary);
        $this->assertNull($events[0]->duration);
        $this->assertSame('Valid event', $events[1]->summary);
    }

    public function testEscapedTextValues()
    {
        $testIcal = implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:escaped-text',
            'DTSTART:20180626T070000Z',
            'SUMMARY:Line one\\NLine two',
            'DESCRIPTION:Path C:\\\\new\\, folder\\; done\\nNext line',
            'END:VEVENT',
            'END:VCALENDAR',
        ));

        $ical = new ICal(false, $this->getOptions('UTC'));
        $ical->initString($testIcal);

        $events = $ical->events();

        $this->assertSame("Line one\nLine two", $events[0]->summary);
        $this->assertSame("Path C:\\new, folder; done\nNext line", $events[0]->description);
    }

    public function assertVEVENT($defaultTimeZone, $dtstart, $dtend, $count, $checks)
    {
        $options = $this->getOptions($defaultTimeZone);

        $testIcal  = implode(PHP_EOL, $this->getIcalHeader());
        $testIcal .= PHP_EOL;
        $testIcal .= implode(PHP_EOL, $this->formatIcalEvent($dtstart, $dtend));
        $testIcal .= PHP_EOL;
        $testIcal .= implode(PHP_EOL, $this->getIcalTimeZones());
        $testIcal .= PHP_EOL;
        $testIcal .= implode(PHP_EOL, $this->getIcalFooter());

        date_default_timezone_set('UTC');

        $ical = new ICal(false, $options);
        $ical->initString($testIcal);

        $events = $ical->events();

        $this->assertCount($count, $events);

        foreach ($checks as $check) {
            $this->assertEvent(
                $events[$check['index']],
                $check['dateString'],
                $check['message'],
                isset($check['timezone']) ? $check['timezone'] : $defaultTimeZone
            );
        }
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

    public function formatIcalEvent($dtstart, $dtend)
    {
        return array(
            'BEGIN:VEVENT',
            'CREATED:20090213T195947Z',
            'UID:M2CD-1-1-5FB000FB-BBE4-4F3F-9E7E-217F1FF97209',
            $dtstart,
            $dtend,
            'SUMMARY:test',
            'DESCRIPTION;LANGUAGE=en-gb:This is a short description\nwith a new line. Some "special" \'s',
            ' igns\' may be interesting\, too.',
            '&nbsp; And a non-breaking space.',
            'LAST-MODIFIED:20110429T222101Z',
            'DTSTAMP:20170630T105724Z',
            'SEQUENCE:0',
            'END:VEVENT',
        );
    }

    public function getIcalTimeZones()
    {
        return array(
            'BEGIN:VTIMEZONE',
            'TZID:Europe/Berlin',
            'X-LIC-LOCATION:Europe/Berlin',
            'BEGIN:STANDARD',
            'DTSTART:18930401T000000',
            'RDATE:18930401T000000',
            'TZNAME:CEST',
            'TZOFFSETFROM:+005328',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19160430T230000',
            'RDATE:19160430T230000',
            'RDATE:19400401T020000',
            'RDATE:19430329T020000',
            'RDATE:19460414T020000',
            'RDATE:19470406T030000',
            'RDATE:19480418T020000',
            'RDATE:19490410T020000',
            'RDATE:19800406T020000',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0200',
            'END:DAYLIGHT',
            'BEGIN:STANDARD',
            'DTSTART:19161001T010000',
            'RDATE:19161001T010000',
            'RDATE:19421102T030000',
            'RDATE:19431004T030000',
            'RDATE:19441002T030000',
            'RDATE:19451118T030000',
            'RDATE:19461007T030000',
            'TZNAME:CET',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19170416T020000',
            'RRULE:FREQ=YEARLY;UNTIL=19180415T010000Z;BYMONTH=4;BYDAY=3MO',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0200',
            'END:DAYLIGHT',
            'BEGIN:STANDARD',
            'DTSTART:19170917T030000',
            'RRULE:FREQ=YEARLY;UNTIL=19180916T010000Z;BYMONTH=9;BYDAY=3MO',
            'TZNAME:CET',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19440403T020000',
            'RRULE:FREQ=YEARLY;UNTIL=19450402T010000Z;BYMONTH=4;BYDAY=1MO',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0200',
            'END:DAYLIGHT',
            'BEGIN:DAYLIGHT',
            'DTSTART:19450524T020000',
            'RDATE:19450524T020000',
            'RDATE:19470511T030000',
            'TZNAME:CEMT',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0300',
            'END:DAYLIGHT',
            'BEGIN:DAYLIGHT',
            'DTSTART:19450924T030000',
            'RDATE:19450924T030000',
            'RDATE:19470629T030000',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0300',
            'TZOFFSETTO:+0200',
            'END:DAYLIGHT',
            'BEGIN:STANDARD',
            'DTSTART:19460101T000000',
            'RDATE:19460101T000000',
            'RDATE:19800101T000000',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:STANDARD',
            'DTSTART:19471005T030000',
            'RRULE:FREQ=YEARLY;UNTIL=19491002T010000Z;BYMONTH=10;BYDAY=1SU',
            'TZNAME:CET',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:STANDARD',
            'DTSTART:19800928T030000',
            'RRULE:FREQ=YEARLY;UNTIL=19950924T010000Z;BYMONTH=9;BYDAY=-1SU',
            'TZNAME:CET',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19810329T020000',
            'RRULE:FREQ=YEARLY;BYMONTH=3;BYDAY=-1SU',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0200',
            'END:DAYLIGHT',
            'BEGIN:STANDARD',
            'DTSTART:19961027T030000',
            'RRULE:FREQ=YEARLY;BYMONTH=10;BYDAY=-1SU',
            'TZNAME:CET',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'END:VTIMEZONE',
            'BEGIN:VTIMEZONE',
            'TZID:Europe/Paris',
            'X-LIC-LOCATION:Europe/Paris',
            'BEGIN:STANDARD',
            'DTSTART:18910315T000100',
            'RDATE:18910315T000100',
            'TZNAME:PMT',
            'TZOFFSETFROM:+000921',
            'TZOFFSETTO:+000921',
            'END:STANDARD',
            'BEGIN:STANDARD',
            'DTSTART:19110311T000100',
            'RDATE:19110311T000100',
            'TZNAME:WEST',
            'TZOFFSETFROM:+000921',
            'TZOFFSETTO:+0000',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19160614T230000',
            'RDATE:19160614T230000',
            'RDATE:19170324T230000',
            'RDATE:19180309T230000',
            'RDATE:19190301T230000',
            'RDATE:19200214T230000',
            'RDATE:19210314T230000',
            'RDATE:19220325T230000',
            'RDATE:19230526T230000',
            'RDATE:19240329T230000',
            'RDATE:19250404T230000',
            'RDATE:19260417T230000',
            'RDATE:19270409T230000',
            'RDATE:19280414T230000',
            'RDATE:19290420T230000',
            'RDATE:19300412T230000',
            'RDATE:19310418T230000',
            'RDATE:19320402T230000',
            'RDATE:19330325T230000',
            'RDATE:19340407T230000',
            'RDATE:19350330T230000',
            'RDATE:19360418T230000',
            'RDATE:19370403T230000',
            'RDATE:19380326T230000',
            'RDATE:19390415T230000',
            'RDATE:19400225T020000',
            'TZNAME:WEST',
            'TZOFFSETFROM:+0000',
            'TZOFFSETTO:+0100',
            'END:DAYLIGHT',
            'BEGIN:STANDARD',
            'DTSTART:19161002T000000',
            'RRULE:FREQ=YEARLY;UNTIL=19191005T230000Z;BYMONTH=10;BYMONTHDAY=2,3,4,5,6,',
            ' 7,8;BYDAY=MO',
            'TZNAME:WET',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0000',
            'END:STANDARD',
            'BEGIN:STANDARD',
            'DTSTART:19201024T000000',
            'RDATE:19201024T000000',
            'RDATE:19211026T000000',
            'RDATE:19391119T000000',
            'TZNAME:WET',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0000',
            'END:STANDARD',
            'BEGIN:STANDARD',
            'DTSTART:19221008T000000',
            'RRULE:FREQ=YEARLY;UNTIL=19381001T230000Z;BYMONTH=10;BYMONTHDAY=2,3,4,5,6,',
            ' 7,8;BYDAY=SU',
            'TZNAME:WET',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0000',
            'END:STANDARD',
            'BEGIN:STANDARD',
            'DTSTART:19400614T230000',
            'RDATE:19400614T230000',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0200',
            'END:STANDARD',
            'BEGIN:STANDARD',
            'DTSTART:19421102T030000',
            'RDATE:19421102T030000',
            'RDATE:19431004T030000',
            'RDATE:19760926T010000',
            'RDATE:19770925T030000',
            'RDATE:19781001T030000',
            'TZNAME:CET',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19430329T020000',
            'RDATE:19430329T020000',
            'RDATE:19440403T020000',
            'RDATE:19760328T010000',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0200',
            'END:DAYLIGHT',
            'BEGIN:STANDARD',
            'DTSTART:19440825T000000',
            'RDATE:19440825T000000',
            'TZNAME:WEST',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0200',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19441008T010000',
            'RDATE:19441008T010000',
            'TZNAME:WEST',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:DAYLIGHT',
            'BEGIN:DAYLIGHT',
            'DTSTART:19450402T020000',
            'RDATE:19450402T020000',
            'TZNAME:WEMT',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0200',
            'END:DAYLIGHT',
            'BEGIN:STANDARD',
            'DTSTART:19450916T030000',
            'RDATE:19450916T030000',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:STANDARD',
            'DTSTART:19770101T000000',
            'RDATE:19770101T000000',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19770403T020000',
            'RRULE:FREQ=YEARLY;UNTIL=19800406T010000Z;BYMONTH=4;BYDAY=1SU',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0200',
            'END:DAYLIGHT',
            'BEGIN:STANDARD',
            'DTSTART:19790930T030000',
            'RRULE:FREQ=YEARLY;UNTIL=19950924T010000Z;BYMONTH=9;BYDAY=-1SU',
            'TZNAME:CET',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19810329T020000',
            'RRULE:FREQ=YEARLY;BYMONTH=3;BYDAY=-1SU',
            'TZNAME:CEST',
            'TZOFFSETFROM:+0100',
            'TZOFFSETTO:+0200',
            'END:DAYLIGHT',
            'BEGIN:STANDARD',
            'DTSTART:19961027T030000',
            'RRULE:FREQ=YEARLY;BYMONTH=10;BYDAY=-1SU',
            'TZNAME:CET',
            'TZOFFSETFROM:+0200',
            'TZOFFSETTO:+0100',
            'END:STANDARD',
            'END:VTIMEZONE',
            'BEGIN:VTIMEZONE',
            'TZID:US-Eastern',
            'LAST-MODIFIED:19870101T000000Z',
            'TZURL:http://zones.stds_r_us.net/tz/US-Eastern',
            'BEGIN:STANDARD',
            'DTSTART:19671029T020000',
            'RRULE:FREQ=YEARLY;BYDAY=-1SU;BYMONTH=10',
            'TZOFFSETFROM:-0400',
            'TZOFFSETTO:-0500',
            'TZNAME:EST',
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:19870405T020000',
            'RRULE:FREQ=YEARLY;BYDAY=1SU;BYMONTH=4',
            'TZOFFSETFROM:-0500',
            'TZOFFSETTO:-0400',
            'TZNAME:EDT',
            'END:DAYLIGHT',
            'END:VTIMEZONE',
        );
    }

    public function getIcalFooter()
    {
        return array('END:VCALENDAR');
    }

    public function assertEvent($event, $expectedDateString, $message, $timezone = null)
    {
        if ($timezone !== null) {
            date_default_timezone_set($timezone);
        }

        $expectedTimeStamp = strtotime($expectedDateString);

        $this->assertSame(
            $expectedTimeStamp,
            $event->dtstart_array[2],
            $message . 'timestamp mismatch (expected ' . $expectedDateString . ' vs actual ' . $event->dtstart . ')'
        );
        $this->assertSame(
            $expectedDateString,
            $event->dtstart,
            $message . 'dtstart mismatch (timestamp is okay)'
        );
    }

    public function testTodoAlarmIsNotAddedToTheEventBeforeIt()
    {
        $calendar = implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//test//EN',
            'BEGIN:VEVENT',
            'UID:event-1',
            'DTSTAMP:20260101T000000Z',
            'DTSTART:20260105T100000Z',
            'DTEND:20260105T110000Z',
            'SUMMARY:Meeting',
            'STATUS:CONFIRMED',
            'BEGIN:VALARM',
            'ACTION:DISPLAY',
            'TRIGGER:-PT15M',
            'END:VALARM',
            'END:VEVENT',
            'BEGIN:VTODO',
            'UID:todo-1',
            'DTSTAMP:20260101T000000Z',
            'SUMMARY:Pay rent',
            'BEGIN:VALARM',
            'ACTION:DISPLAY',
            'TRIGGER:-P1D',
            'END:VALARM',
            'STATUS:CANCELLED',
            'END:VTODO',
            'END:VCALENDAR',
        ));

        $ical = new ICal(false, $this->getOptions('UTC'));
        $ical->initString($calendar);

        $events = $ical->events();
        $todo   = $ical->cal['VTODO'][0];

        $this->assertCount(1, $events);
        $this->assertSame('CONFIRMED', $events[0]->status);
        $this->assertSame('-PT15M', $ical->cal['VEVENT'][0]['VALARM']['TRIGGER']);
        $this->assertSame('CANCELLED', $todo['STATUS']);
        $this->assertSame('-P1D', $todo['VALARM']['TRIGGER']);
    }

    public function testPropertiesWithTheValueZeroAreKept()
    {
        $calendar = implode(PHP_EOL, array(
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:event-1',
            'DTSTAMP:20260101T000000Z',
            'DTSTART:20260105T100000Z',
            'DTEND:20260105T110000Z',
            'SUMMARY:0',
            'DESCRIPTION;LANGUAGE=en:0',
            'LOCATION:',
            'COMMENT;LANGUAGE=en:',
            'SEQUENCE:0',
            'BEGIN:VALARM',
            'ACTION:DISPLAY',
            'TRIGGER:-PT15M',
            'REPEAT:0',
            'END:VALARM',
            'END:VEVENT',
            'BEGIN:VTODO',
            'UID:todo-1',
            'DTSTAMP:20260101T000000Z',
            'PERCENT-COMPLETE:0',
            'END:VTODO',
            'END:VCALENDAR',
        ));

        $ical = new ICal(false, $this->getOptions('UTC'));
        $ical->initString($calendar);

        $events = $ical->events();

        $this->assertCount(1, $events);
        $this->assertSame('0', $events[0]->summary);
        $this->assertSame('0', $events[0]->description);
        $this->assertSame(array(array('LANGUAGE' => 'en'), '0'), $events[0]->description_array);
        $this->assertSame('0', $events[0]->sequence);
        $this->assertSame('0', $ical->cal['VEVENT'][0]['VALARM']['REPEAT']);
        $this->assertSame('0', $ical->cal['VTODO'][0]['PERCENT-COMPLETE']);

        // Properties without a value are still ignored
        $this->assertArrayNotHasKey('LOCATION', $ical->cal['VEVENT'][0]);
        $this->assertArrayNotHasKey('COMMENT', $ical->cal['VEVENT'][0]);
    }

    /**
     * @dataProvider provideRangesWithinDuration
     */
    public function testEventsFromRangeWithDuration($dtstart, $duration, $rangeStart, $rangeEnd, $expectedCount)
    {
        date_default_timezone_set('UTC');

        $ical = new ICal(false, $this->getOptions('Europe/Berlin'));
        $ical->initString(implode(PHP_EOL, array_merge(
            $this->getIcalHeader(),
            $this->formatIcalEvent($dtstart, $duration),
            $this->getIcalFooter()
        )));

        $this->assertCount($expectedCount, $ical->eventsFromRange($rangeStart, $rangeEnd));
    }

    public static function provideRangesWithinDuration()
    {
        $dtstart = 'DTSTART;TZID=Europe/Berlin:20250610T090000';

        return array(
            'Event ends in the range' => array(
                $dtstart, 'DURATION:PT8H', '2025-06-10 12:00', '2025-06-11 12:00', 1,
            ),
            'Event starts before and ends after the range' => array(
                $dtstart, 'DURATION:PT8H', '2025-06-10 12:00', '2025-06-10 13:00', 1,
            ),
            'All-day event of three days' => array(
                'DTSTART;VALUE=DATE:20250610', 'DURATION:P3D', '2025-06-12', '2025-06-13', 1,
            ),
            'Event ends when the range starts' => array(
                $dtstart, 'DURATION:PT8H', '2025-06-10 17:00', '2025-06-11 12:00', 0,
            ),
            'Event starts when the range ends' => array(
                $dtstart, 'DURATION:PT8H', '2025-06-10 08:00', '2025-06-10 09:00', 0,
            ),
        );
    }

    public function assertEventFile($defaultTimeZone, $file, $count, $checks)
    {
        $options = $this->getOptions($defaultTimeZone);

        date_default_timezone_set('UTC');

        $ical = new ICal($file, $options);

        $events = $ical->events();

        $this->assertCount($count, $events);

        foreach ($checks as $check) {
            $this->assertEvent(
                $events[$check['index']],
                $check['dateString'],
                $check['message'],
                isset($check['timezone']) ? $check['timezone'] : $defaultTimeZone
            );
        }
    }
}
