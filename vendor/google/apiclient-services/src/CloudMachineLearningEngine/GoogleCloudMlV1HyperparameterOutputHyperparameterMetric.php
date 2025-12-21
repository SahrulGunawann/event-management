<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1HyperparameterOutputHyperparameterMetric extends \Google\Model
{
  
  public $objectiveValue;
  
  public $trainingStep;

  public function setObjectiveValue($objectiveValue)
  {
    $this->objectiveValue = $objectiveValue;
  }
  public function getObjectiveValue()
  {
    return $this->objectiveValue;
  }
  
  public function setTrainingStep($trainingStep)
  {
    $this->trainingStep = $trainingStep;
  }
  
  public function getTrainingStep()
  {
    return $this->trainingStep;
  }
}


class_alias(GoogleCloudMlV1HyperparameterOutputHyperparameterMetric::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1HyperparameterOutputHyperparameterMetric');
