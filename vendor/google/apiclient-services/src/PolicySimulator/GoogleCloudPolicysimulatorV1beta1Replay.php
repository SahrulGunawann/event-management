<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1beta1Replay extends \Google\Model
{
  protected $configType = GoogleCloudPolicysimulatorV1beta1ReplayConfig::class;
  protected $configDataType = '';
  
  public $name;
  protected $resultsSummaryType = GoogleCloudPolicysimulatorV1beta1ReplayResultsSummary::class;
  protected $resultsSummaryDataType = '';
  
  public $state;

  
  public function setConfig(GoogleCloudPolicysimulatorV1beta1ReplayConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResultsSummary(GoogleCloudPolicysimulatorV1beta1ReplayResultsSummary $resultsSummary)
  {
    $this->resultsSummary = $resultsSummary;
  }
  
  public function getResultsSummary()
  {
    return $this->resultsSummary;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudPolicysimulatorV1beta1Replay::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1beta1Replay');
