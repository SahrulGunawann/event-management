<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Value extends \Google\Model
{
  
  public const DAY_OF_WEEK_VALUE_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const DAY_OF_WEEK_VALUE_MONDAY = 'MONDAY';
  
  public const DAY_OF_WEEK_VALUE_TUESDAY = 'TUESDAY';
  
  public const DAY_OF_WEEK_VALUE_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_OF_WEEK_VALUE_THURSDAY = 'THURSDAY';
  
  public const DAY_OF_WEEK_VALUE_FRIDAY = 'FRIDAY';
  
  public const DAY_OF_WEEK_VALUE_SATURDAY = 'SATURDAY';
  
  public const DAY_OF_WEEK_VALUE_SUNDAY = 'SUNDAY';
  
  public $booleanValue;
  protected $dateValueType = GoogleTypeDate::class;
  protected $dateValueDataType = '';
  
  public $dayOfWeekValue;
  
  public $floatValue;
  
  public $integerValue;
  
  public $stringValue;
  protected $timeValueType = GoogleTypeTimeOfDay::class;
  protected $timeValueDataType = '';
  
  public $timestampValue;

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setDateValue(GoogleTypeDate $dateValue)
  {
    $this->dateValue = $dateValue;
  }
  
  public function getDateValue()
  {
    return $this->dateValue;
  }
  
  public function setDayOfWeekValue($dayOfWeekValue)
  {
    $this->dayOfWeekValue = $dayOfWeekValue;
  }
  
  public function getDayOfWeekValue()
  {
    return $this->dayOfWeekValue;
  }
  public function setFloatValue($floatValue)
  {
    $this->floatValue = $floatValue;
  }
  public function getFloatValue()
  {
    return $this->floatValue;
  }
  
  public function setIntegerValue($integerValue)
  {
    $this->integerValue = $integerValue;
  }
  
  public function getIntegerValue()
  {
    return $this->integerValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setTimeValue(GoogleTypeTimeOfDay $timeValue)
  {
    $this->timeValue = $timeValue;
  }
  
  public function getTimeValue()
  {
    return $this->timeValue;
  }
  
  public function setTimestampValue($timestampValue)
  {
    $this->timestampValue = $timestampValue;
  }
  
  public function getTimestampValue()
  {
    return $this->timestampValue;
  }
}


class_alias(GooglePrivacyDlpV2Value::class, 'Google_Service_DLP_GooglePrivacyDlpV2Value');
