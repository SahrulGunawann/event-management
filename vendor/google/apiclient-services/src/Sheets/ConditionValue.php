<?php


namespace Google\Service\Sheets;

class ConditionValue extends \Google\Model
{
  
  public const RELATIVE_DATE_RELATIVE_DATE_UNSPECIFIED = 'RELATIVE_DATE_UNSPECIFIED';
  
  public const RELATIVE_DATE_PAST_YEAR = 'PAST_YEAR';
  
  public const RELATIVE_DATE_PAST_MONTH = 'PAST_MONTH';
  
  public const RELATIVE_DATE_PAST_WEEK = 'PAST_WEEK';
  
  public const RELATIVE_DATE_YESTERDAY = 'YESTERDAY';
  
  public const RELATIVE_DATE_TODAY = 'TODAY';
  
  public const RELATIVE_DATE_TOMORROW = 'TOMORROW';
  
  public $relativeDate;
  
  public $userEnteredValue;

  
  public function setRelativeDate($relativeDate)
  {
    $this->relativeDate = $relativeDate;
  }
  
  public function getRelativeDate()
  {
    return $this->relativeDate;
  }
  
  public function setUserEnteredValue($userEnteredValue)
  {
    $this->userEnteredValue = $userEnteredValue;
  }
  
  public function getUserEnteredValue()
  {
    return $this->userEnteredValue;
  }
}


class_alias(ConditionValue::class, 'Google_Service_Sheets_ConditionValue');
