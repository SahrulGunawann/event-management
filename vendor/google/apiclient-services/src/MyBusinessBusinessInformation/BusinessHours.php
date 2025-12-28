<?php


namespace Google\Service\MyBusinessBusinessInformation;

class BusinessHours extends \Google\Collection
{
  protected $collection_key = 'periods';
  protected $periodsType = TimePeriod::class;
  protected $periodsDataType = 'array';

  
  public function setPeriods($periods)
  {
    $this->periods = $periods;
  }
  
  public function getPeriods()
  {
    return $this->periods;
  }
}


class_alias(BusinessHours::class, 'Google_Service_MyBusinessBusinessInformation_BusinessHours');
