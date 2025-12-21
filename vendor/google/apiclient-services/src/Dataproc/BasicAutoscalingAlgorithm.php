<?php


namespace Google\Service\Dataproc;

class BasicAutoscalingAlgorithm extends \Google\Model
{
  
  public $cooldownPeriod;
  protected $sparkStandaloneConfigType = SparkStandaloneAutoscalingConfig::class;
  protected $sparkStandaloneConfigDataType = '';
  protected $yarnConfigType = BasicYarnAutoscalingConfig::class;
  protected $yarnConfigDataType = '';

  
  public function setCooldownPeriod($cooldownPeriod)
  {
    $this->cooldownPeriod = $cooldownPeriod;
  }
  
  public function getCooldownPeriod()
  {
    return $this->cooldownPeriod;
  }
  
  public function setSparkStandaloneConfig(SparkStandaloneAutoscalingConfig $sparkStandaloneConfig)
  {
    $this->sparkStandaloneConfig = $sparkStandaloneConfig;
  }
  
  public function getSparkStandaloneConfig()
  {
    return $this->sparkStandaloneConfig;
  }
  
  public function setYarnConfig(BasicYarnAutoscalingConfig $yarnConfig)
  {
    $this->yarnConfig = $yarnConfig;
  }
  
  public function getYarnConfig()
  {
    return $this->yarnConfig;
  }
}


class_alias(BasicAutoscalingAlgorithm::class, 'Google_Service_Dataproc_BasicAutoscalingAlgorithm');
