<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaTestTaskConfig extends \Google\Collection
{
  protected $collection_key = 'assertions';
  protected $assertionsType = GoogleCloudIntegrationsV1alphaAssertion::class;
  protected $assertionsDataType = 'array';
  protected $mockConfigType = GoogleCloudIntegrationsV1alphaMockConfig::class;
  protected $mockConfigDataType = '';
  
  public $task;
  protected $taskConfigType = GoogleCloudIntegrationsV1alphaTaskConfig::class;
  protected $taskConfigDataType = '';
  
  public $taskNumber;

  
  public function setAssertions($assertions)
  {
    $this->assertions = $assertions;
  }
  
  public function getAssertions()
  {
    return $this->assertions;
  }
  
  public function setMockConfig(GoogleCloudIntegrationsV1alphaMockConfig $mockConfig)
  {
    $this->mockConfig = $mockConfig;
  }
  
  public function getMockConfig()
  {
    return $this->mockConfig;
  }
  
  public function setTask($task)
  {
    $this->task = $task;
  }
  
  public function getTask()
  {
    return $this->task;
  }
  
  public function setTaskConfig(GoogleCloudIntegrationsV1alphaTaskConfig $taskConfig)
  {
    $this->taskConfig = $taskConfig;
  }
  
  public function getTaskConfig()
  {
    return $this->taskConfig;
  }
  
  public function setTaskNumber($taskNumber)
  {
    $this->taskNumber = $taskNumber;
  }
  
  public function getTaskNumber()
  {
    return $this->taskNumber;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaTestTaskConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaTestTaskConfig');
