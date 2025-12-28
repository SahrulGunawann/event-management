<?php


namespace Google\Service\Docs;

class DateElementProperties extends \Google\Model
{
  
  public const DATE_FORMAT_DATE_FORMAT_UNSPECIFIED = 'DATE_FORMAT_UNSPECIFIED';
  
  public const DATE_FORMAT_DATE_FORMAT_CUSTOM = 'DATE_FORMAT_CUSTOM';
  
  public const DATE_FORMAT_DATE_FORMAT_MONTH_DAY_ABBREVIATED = 'DATE_FORMAT_MONTH_DAY_ABBREVIATED';
  
  public const DATE_FORMAT_DATE_FORMAT_MONTH_DAY_FULL = 'DATE_FORMAT_MONTH_DAY_FULL';
  
  public const DATE_FORMAT_DATE_FORMAT_MONTH_DAY_YEAR_ABBREVIATED = 'DATE_FORMAT_MONTH_DAY_YEAR_ABBREVIATED';
  
  public const DATE_FORMAT_DATE_FORMAT_ISO8601 = 'DATE_FORMAT_ISO8601';
  
  public const TIME_FORMAT_TIME_FORMAT_UNSPECIFIED = 'TIME_FORMAT_UNSPECIFIED';
  
  public const TIME_FORMAT_TIME_FORMAT_DISABLED = 'TIME_FORMAT_DISABLED';
  
  public const TIME_FORMAT_TIME_FORMAT_HOUR_MINUTE = 'TIME_FORMAT_HOUR_MINUTE';
  
  public const TIME_FORMAT_TIME_FORMAT_HOUR_MINUTE_TIMEZONE = 'TIME_FORMAT_HOUR_MINUTE_TIMEZONE';
  
  public $dateFormat;
  
  public $displayText;
  
  public $locale;
  
  public $timeFormat;
  
  public $timeZoneId;
  
  public $timestamp;

  
  public function setDateFormat($dateFormat)
  {
    $this->dateFormat = $dateFormat;
  }
  
  public function getDateFormat()
  {
    return $this->dateFormat;
  }
  
  public function setDisplayText($displayText)
  {
    $this->displayText = $displayText;
  }
  
  public function getDisplayText()
  {
    return $this->displayText;
  }
  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setTimeFormat($timeFormat)
  {
    $this->timeFormat = $timeFormat;
  }
  
  public function getTimeFormat()
  {
    return $this->timeFormat;
  }
  
  public function setTimeZoneId($timeZoneId)
  {
    $this->timeZoneId = $timeZoneId;
  }
  
  public function getTimeZoneId()
  {
    return $this->timeZoneId;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(DateElementProperties::class, 'Google_Service_Docs_DateElementProperties');
