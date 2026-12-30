<?php

use ICal\ICal;
use PHPUnit\Framework\TestCase;

class DateTimeImmutableTest extends TestCase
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
        date_default_timezone_set('UTC');
    }

    /**
     * @after
     */
    public function tearDownFixtures()
    {
        date_default_timezone_set($this->originalTimeZone);
    }

    protected static function getMethod($name)
    {
        $class  = new ReflectionClass(ICal::class);
        $method = $class->getMethod($name);

        // < PHP 8.1.0
        $method->setAccessible(true);

        return $method;
    }

    public function testICalDateToDateTimeReturnsMutableByDefault()
    {
        $ical     = new ICal();
        $dateTime = $ical->iCalDateToDateTime('20250610T180000Z');

        $this->assertInstanceOf(\DateTime::class, $dateTime);
        $this->assertSame('2025-06-10 18:00:00', $dateTime->format('Y-m-d H:i:s'));
        $this->assertSame('UTC', $dateTime->getTimezone()->getName());
    }

    public function testICalDateToDateTimeReturnsMutableWhenImmutableIsFalse()
    {
        $ical     = new ICal();
        $dateTime = $ical->iCalDateToDateTime('20250610T180000Z', false);

        $this->assertInstanceOf(\DateTime::class, $dateTime);
        $this->assertSame('2025-06-10 18:00:00', $dateTime->format('Y-m-d H:i:s'));
    }

    public function testICalDateToDateTimeReturnsImmutableWhenRequested()
    {
        $ical     = new ICal();
        $dateTime = $ical->iCalDateToDateTime('20250610T180000Z', true);

        $this->assertInstanceOf(\DateTimeImmutable::class, $dateTime);
        $this->assertSame('2025-06-10 18:00:00', $dateTime->format('Y-m-d H:i:s'));
        $this->assertSame('UTC', $dateTime->getTimezone()->getName());

        $modified = $dateTime->modify('+10 days');

        $this->assertSame('2025-06-10 18:00:00', $dateTime->format('Y-m-d H:i:s'));
        $this->assertSame('2025-06-20 18:00:00', $modified->format('Y-m-d H:i:s'));
    }

    public function testICalDateToDateTimeImmutableWithTimeZone()
    {
        $ical     = new ICal();
        $dateTime = $ical->iCalDateToDateTime('TZID=Europe/Paris:20250610T180000', true);

        $this->assertInstanceOf(\DateTimeImmutable::class, $dateTime);
        $this->assertSame('2025-06-10 18:00:00', $dateTime->format('Y-m-d H:i:s'));
        $this->assertSame('Europe/Paris', $dateTime->getTimezone()->getName());
    }

    public function testICalDateToDateTimeImmutableDateOnly()
    {
        $ical     = new ICal(false, array('defaultTimeZone' => 'Europe/Berlin'));
        $dateTime = $ical->iCalDateToDateTime('20250610', true);

        $this->assertInstanceOf(\DateTimeImmutable::class, $dateTime);
        $this->assertSame('2025-06-10 00:00:00', $dateTime->format('Y-m-d H:i:s'));
        $this->assertSame('Europe/Berlin', $dateTime->getTimezone()->getName());
    }

    public function testParseDurationReturnsMutableByDefault()
    {
        $ical     = new ICal();
        $duration = new \DateInterval('PT2H30M');
        $dateTime = self::getMethod('parseDuration')->invokeArgs($ical, array('20250610T180000', $duration));

        $this->assertInstanceOf(\DateTime::class, $dateTime);
        $this->assertSame('2025-06-10 20:30:00', $dateTime->format('Y-m-d H:i:s'));
    }

    public function testParseDurationReturnsImmutableWhenRequested()
    {
        $ical     = new ICal();
        $duration = new \DateInterval('PT2H30M');
        $dateTime = self::getMethod('parseDuration')->invokeArgs($ical, array('20250610T180000', $duration, true));

        $this->assertInstanceOf(\DateTimeImmutable::class, $dateTime);
        $this->assertSame('2025-06-10 20:30:00', $dateTime->format('Y-m-d H:i:s'));

        $modified = $dateTime->modify('+1 day');

        $this->assertSame('2025-06-10 20:30:00', $dateTime->format('Y-m-d H:i:s'));
        $this->assertSame('2025-06-11 20:30:00', $modified->format('Y-m-d H:i:s'));
    }

    public function testParseDurationReturnsFalseForInvalidDateWhenImmutable()
    {
        $ical     = new ICal();
        $duration = new \DateInterval('PT1H');
        $result   = self::getMethod('parseDuration')->invokeArgs($ical, array('not-a-valid-date', $duration, true));

        $this->assertFalse($result);
    }

    public function testParseDurationImmutablePreservesTimeZoneAndDst()
    {
        date_default_timezone_set('UTC');

        $ical = new ICal();

        $springHours = self::getMethod('parseDuration')->invokeArgs(
            $ical,
            array('TZID=America/New_York:20250309T003000', new \DateInterval('PT4H'), true)
        );
        $this->assertInstanceOf(\DateTimeImmutable::class, $springHours);
        $this->assertSame('America/New_York', $springHours->getTimezone()->getName());
        $this->assertSame('2025-03-09 05:30:00', $springHours->format('Y-m-d H:i:s'));

        $modified = $springHours->modify('+1 day');
        $this->assertSame('2025-03-09 05:30:00', $springHours->format('Y-m-d H:i:s'));
        $this->assertSame('2025-03-10 05:30:00', $modified->format('Y-m-d H:i:s'));

        $fallHours = self::getMethod('parseDuration')->invokeArgs(
            $ical,
            array('TZID=America/New_York:20251102T003000', new \DateInterval('PT4H'), true)
        );
        $this->assertInstanceOf(\DateTimeImmutable::class, $fallHours);
        $this->assertSame('America/New_York', $fallHours->getTimezone()->getName());
        $this->assertSame('2025-11-02 03:30:00', $fallHours->format('Y-m-d H:i:s'));

        $springDay = self::getMethod('parseDuration')->invokeArgs(
            $ical,
            array('TZID=America/New_York:20250308T120000', new \DateInterval('P1D'), true)
        );
        $this->assertInstanceOf(\DateTimeImmutable::class, $springDay);
        $this->assertSame('America/New_York', $springDay->getTimezone()->getName());
        $this->assertSame('2025-03-09 12:00:00', $springDay->format('Y-m-d H:i:s'));
    }
}
