<?php


namespace Google\Service\MyBusinessBusinessInformation;

class SpecialHourPeriod extends \Google\Model
{
  protected $closeTimeType = TimeOfDay::class;
  protected $closeTimeDataType = '';
  
  public $closed;
  protected $endDateType = Date::class;
  protected $endDateDataType = '';
  protected $openTimeType = TimeOfDay::class;
  protected $openTimeDataType = '';
  protected $startDateType = Date::class;
  protected $startDateDataType = '';

  
  public function setCloseTime(TimeOfDay $closeTime)
  {
    $this->closeTime = $closeTime;
  }
  
  public function getCloseTime()
  {
    return $this->closeTime;
  }
  
  public function setClosed($closed)
  {
    $this->closed = $closed;
  }
  
  public function getClosed()
  {
    return $this->closed;
  }
  
  public function setEndDate(Date $endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setOpenTime(TimeOfDay $openTime)
  {
    $this->openTime = $openTime;
  }
  
  public function getOpenTime()
  {
    return $this->openTime;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
}


class_alias(SpecialHourPeriod::class, 'Google_Service_MyBusinessBusinessInformation_SpecialHourPeriod');
