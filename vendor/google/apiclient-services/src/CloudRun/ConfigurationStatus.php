<?php


namespace Google\Service\CloudRun;

class ConfigurationStatus extends \Google\Collection
{
  protected $collection_key = 'conditions';
  protected $conditionsType = GoogleCloudRunV1Condition::class;
  protected $conditionsDataType = 'array';
  
  public $latestCreatedRevisionName;
  
  public $latestReadyRevisionName;
  
  public $observedGeneration;

  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setLatestCreatedRevisionName($latestCreatedRevisionName)
  {
    $this->latestCreatedRevisionName = $latestCreatedRevisionName;
  }
  
  public function getLatestCreatedRevisionName()
  {
    return $this->latestCreatedRevisionName;
  }
  
  public function setLatestReadyRevisionName($latestReadyRevisionName)
  {
    $this->latestReadyRevisionName = $latestReadyRevisionName;
  }
  
  public function getLatestReadyRevisionName()
  {
    return $this->latestReadyRevisionName;
  }
  
  public function setObservedGeneration($observedGeneration)
  {
    $this->observedGeneration = $observedGeneration;
  }
  
  public function getObservedGeneration()
  {
    return $this->observedGeneration;
  }
}


class_alias(ConfigurationStatus::class, 'Google_Service_CloudRun_ConfigurationStatus');
