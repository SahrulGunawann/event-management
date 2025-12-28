<?php


namespace Google\Service\Compute;

class InstanceConsumptionData extends \Google\Model
{
  protected $consumptionInfoType = InstanceConsumptionInfo::class;
  protected $consumptionInfoDataType = '';
  
  public $instance;

  
  public function setConsumptionInfo(InstanceConsumptionInfo $consumptionInfo)
  {
    $this->consumptionInfo = $consumptionInfo;
  }
  
  public function getConsumptionInfo()
  {
    return $this->consumptionInfo;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
}


class_alias(InstanceConsumptionData::class, 'Google_Service_Compute_InstanceConsumptionData');
