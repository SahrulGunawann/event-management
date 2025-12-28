<?php


namespace Google\Service\AndroidManagement;

class SystemUpdate extends \Google\Collection
{
  
  public const TYPE_SYSTEM_UPDATE_TYPE_UNSPECIFIED = 'SYSTEM_UPDATE_TYPE_UNSPECIFIED';
  
  public const TYPE_AUTOMATIC = 'AUTOMATIC';
  
  public const TYPE_WINDOWED = 'WINDOWED';
  
  public const TYPE_POSTPONE = 'POSTPONE';
  protected $collection_key = 'freezePeriods';
  
  public $endMinutes;
  protected $freezePeriodsType = FreezePeriod::class;
  protected $freezePeriodsDataType = 'array';
  
  public $startMinutes;
  
  public $type;

  
  public function setEndMinutes($endMinutes)
  {
    $this->endMinutes = $endMinutes;
  }
  
  public function getEndMinutes()
  {
    return $this->endMinutes;
  }
  
  public function setFreezePeriods($freezePeriods)
  {
    $this->freezePeriods = $freezePeriods;
  }
  
  public function getFreezePeriods()
  {
    return $this->freezePeriods;
  }
  
  public function setStartMinutes($startMinutes)
  {
    $this->startMinutes = $startMinutes;
  }
  
  public function getStartMinutes()
  {
    return $this->startMinutes;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SystemUpdate::class, 'Google_Service_AndroidManagement_SystemUpdate');
