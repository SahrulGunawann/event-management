<?php


namespace Google\Service\MyBusinessBusinessInformation;

class SpecialHours extends \Google\Collection
{
  protected $collection_key = 'specialHourPeriods';
  protected $specialHourPeriodsType = SpecialHourPeriod::class;
  protected $specialHourPeriodsDataType = 'array';

  
  public function setSpecialHourPeriods($specialHourPeriods)
  {
    $this->specialHourPeriods = $specialHourPeriods;
  }
  
  public function getSpecialHourPeriods()
  {
    return $this->specialHourPeriods;
  }
}


class_alias(SpecialHours::class, 'Google_Service_MyBusinessBusinessInformation_SpecialHours');
