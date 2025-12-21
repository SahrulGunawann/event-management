<?php


namespace Google\Service\GameServices;

class GameServerConfig extends \Google\Collection
{
  protected $collection_key = 'scalingConfigs';
  
  public $createTime;
  
  public $description;
  protected $fleetConfigsType = FleetConfig::class;
  protected $fleetConfigsDataType = 'array';
  
  public $labels;
  
  public $name;
  protected $scalingConfigsType = ScalingConfig::class;
  protected $scalingConfigsDataType = 'array';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFleetConfigs($fleetConfigs)
  {
    $this->fleetConfigs = $fleetConfigs;
  }
  
  public function getFleetConfigs()
  {
    return $this->fleetConfigs;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScalingConfigs($scalingConfigs)
  {
    $this->scalingConfigs = $scalingConfigs;
  }
  
  public function getScalingConfigs()
  {
    return $this->scalingConfigs;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GameServerConfig::class, 'Google_Service_GameServices_GameServerConfig');
