<?php


namespace Google\Service\MyBusinessBusinessInformation;

class MoreHours extends \Google\Collection
{
  protected $collection_key = 'periods';
  
  public $hoursTypeId;
  protected $periodsType = TimePeriod::class;
  protected $periodsDataType = 'array';

  
  public function setHoursTypeId($hoursTypeId)
  {
    $this->hoursTypeId = $hoursTypeId;
  }
  
  public function getHoursTypeId()
  {
    return $this->hoursTypeId;
  }
  
  public function setPeriods($periods)
  {
    $this->periods = $periods;
  }
  
  public function getPeriods()
  {
    return $this->periods;
  }
}


class_alias(MoreHours::class, 'Google_Service_MyBusinessBusinessInformation_MoreHours');
