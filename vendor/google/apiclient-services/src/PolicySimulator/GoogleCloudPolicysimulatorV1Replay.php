<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1Replay extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  protected $configType = GoogleCloudPolicysimulatorV1ReplayConfig::class;
  protected $configDataType = '';
  
  public $name;
  protected $resultsSummaryType = GoogleCloudPolicysimulatorV1ReplayResultsSummary::class;
  protected $resultsSummaryDataType = '';
  
  public $state;

  
  public function setConfig(GoogleCloudPolicysimulatorV1ReplayConfig $config)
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
  
  public function setResultsSummary(GoogleCloudPolicysimulatorV1ReplayResultsSummary $resultsSummary)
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


class_alias(GoogleCloudPolicysimulatorV1Replay::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1Replay');
