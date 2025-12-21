<?php


namespace Google\Service\AnalyticsReporting;

class DateRange extends \Google\Model
{
  
  public $endDate;
  
  public $startDate;

  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
}


class_alias(DateRange::class, 'Google_Service_AnalyticsReporting_DateRange');
