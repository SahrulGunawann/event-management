<?php


namespace Google\Service\AnalyticsData;

class DateRange extends \Google\Model
{
  
  public $endDate;
  
  public $name;
  
  public $startDate;

  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(DateRange::class, 'Google_Service_AnalyticsData_DateRange');
