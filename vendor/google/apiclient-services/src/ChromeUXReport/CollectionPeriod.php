<?php


namespace Google\Service\ChromeUXReport;

class CollectionPeriod extends \Google\Model
{
  protected $firstDateType = Date::class;
  protected $firstDateDataType = '';
  protected $lastDateType = Date::class;
  protected $lastDateDataType = '';

  
  public function setFirstDate(Date $firstDate)
  {
    $this->firstDate = $firstDate;
  }
  
  public function getFirstDate()
  {
    return $this->firstDate;
  }
  
  public function setLastDate(Date $lastDate)
  {
    $this->lastDate = $lastDate;
  }
  
  public function getLastDate()
  {
    return $this->lastDate;
  }
}


class_alias(CollectionPeriod::class, 'Google_Service_ChromeUXReport_CollectionPeriod');
