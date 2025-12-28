<?php


namespace Google\Service\MigrationCenterAPI;

class DateTime extends \Google\Model
{
  
  public $day;
  
  public $hours;
  
  public $minutes;
  
  public $month;
  
  public $nanos;
  
  public $seconds;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';
  
  public $utcOffset;
  
  public $year;

  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
  }
  
  public function setHours($hours)
  {
    $this->hours = $hours;
  }
  
  public function getHours()
  {
    return $this->hours;
  }
  
  public function setMinutes($minutes)
  {
    $this->minutes = $minutes;
  }
  
  public function getMinutes()
  {
    return $this->minutes;
  }
  
  public function setMonth($month)
  {
    $this->month = $month;
  }
  
  public function getMonth()
  {
    return $this->month;
  }
  
  public function setNanos($nanos)
  {
    $this->nanos = $nanos;
  }
  
  public function getNanos()
  {
    return $this->nanos;
  }
  
  public function setSeconds($seconds)
  {
    $this->seconds = $seconds;
  }
  
  public function getSeconds()
  {
    return $this->seconds;
  }
  
  public function setTimeZone(TimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setUtcOffset($utcOffset)
  {
    $this->utcOffset = $utcOffset;
  }
  
  public function getUtcOffset()
  {
    return $this->utcOffset;
  }
  
  public function setYear($year)
  {
    $this->year = $year;
  }
  
  public function getYear()
  {
    return $this->year;
  }
}


class_alias(DateTime::class, 'Google_Service_MigrationCenterAPI_DateTime');
