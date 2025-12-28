<?php


namespace Google\Service\CloudBillingBudget;

class GoogleTypeDate extends \Google\Model
{
  
  public $day;
  
  public $month;
  
  public $year;

  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
  }
  
  public function setMonth($month)
  {
    $this->month = $month;
  }
  
  public function getMonth()
  {
    return $this->month;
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


class_alias(GoogleTypeDate::class, 'Google_Service_CloudBillingBudget_GoogleTypeDate');
