<?php


namespace Google\Service\Forms;

class DateQuestion extends \Google\Model
{
  
  public $includeTime;
  
  public $includeYear;

  
  public function setIncludeTime($includeTime)
  {
    $this->includeTime = $includeTime;
  }
  
  public function getIncludeTime()
  {
    return $this->includeTime;
  }
  
  public function setIncludeYear($includeYear)
  {
    $this->includeYear = $includeYear;
  }
  
  public function getIncludeYear()
  {
    return $this->includeYear;
  }
}


class_alias(DateQuestion::class, 'Google_Service_Forms_DateQuestion');
