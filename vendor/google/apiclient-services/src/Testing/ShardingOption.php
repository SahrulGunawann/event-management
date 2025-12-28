<?php


namespace Google\Service\Testing;

class ShardingOption extends \Google\Model
{
  protected $manualShardingType = ManualSharding::class;
  protected $manualShardingDataType = '';
  protected $smartShardingType = SmartSharding::class;
  protected $smartShardingDataType = '';
  protected $uniformShardingType = UniformSharding::class;
  protected $uniformShardingDataType = '';

  
  public function setManualSharding(ManualSharding $manualSharding)
  {
    $this->manualSharding = $manualSharding;
  }
  
  public function getManualSharding()
  {
    return $this->manualSharding;
  }
  
  public function setSmartSharding(SmartSharding $smartSharding)
  {
    $this->smartSharding = $smartSharding;
  }
  
  public function getSmartSharding()
  {
    return $this->smartSharding;
  }
  
  public function setUniformSharding(UniformSharding $uniformSharding)
  {
    $this->uniformSharding = $uniformSharding;
  }
  
  public function getUniformSharding()
  {
    return $this->uniformSharding;
  }
}


class_alias(ShardingOption::class, 'Google_Service_Testing_ShardingOption');
