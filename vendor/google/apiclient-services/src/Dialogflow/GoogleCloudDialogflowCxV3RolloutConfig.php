<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RolloutConfig extends \Google\Collection
{
  protected $collection_key = 'rolloutSteps';
  
  public $failureCondition;
  
  public $rolloutCondition;
  protected $rolloutStepsType = GoogleCloudDialogflowCxV3RolloutConfigRolloutStep::class;
  protected $rolloutStepsDataType = 'array';

  
  public function setFailureCondition($failureCondition)
  {
    $this->failureCondition = $failureCondition;
  }
  
  public function getFailureCondition()
  {
    return $this->failureCondition;
  }
  
  public function setRolloutCondition($rolloutCondition)
  {
    $this->rolloutCondition = $rolloutCondition;
  }
  
  public function getRolloutCondition()
  {
    return $this->rolloutCondition;
  }
  
  public function setRolloutSteps($rolloutSteps)
  {
    $this->rolloutSteps = $rolloutSteps;
  }
  
  public function getRolloutSteps()
  {
    return $this->rolloutSteps;
  }
}


class_alias(GoogleCloudDialogflowCxV3RolloutConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RolloutConfig');
