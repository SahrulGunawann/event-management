<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1CustomTuningModel extends \Google\Model
{
  
  public const MODEL_STATE_MODEL_STATE_UNSPECIFIED = 'MODEL_STATE_UNSPECIFIED';
  
  public const MODEL_STATE_TRAINING_PAUSED = 'TRAINING_PAUSED';
  
  public const MODEL_STATE_TRAINING = 'TRAINING';
  
  public const MODEL_STATE_TRAINING_COMPLETE = 'TRAINING_COMPLETE';
  
  public const MODEL_STATE_READY_FOR_SERVING = 'READY_FOR_SERVING';
  
  public const MODEL_STATE_TRAINING_FAILED = 'TRAINING_FAILED';
  
  public const MODEL_STATE_NO_IMPROVEMENT = 'NO_IMPROVEMENT';
  
  public const MODEL_STATE_INPUT_VALIDATION_FAILED = 'INPUT_VALIDATION_FAILED';
  
  public $createTime;
  
  public $displayName;
  
  public $errorMessage;
  
  public $metrics;
  
  public $modelState;
  
  public $modelVersion;
  
  public $name;
  
  public $trainingStartTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setModelState($modelState)
  {
    $this->modelState = $modelState;
  }
  
  public function getModelState()
  {
    return $this->modelState;
  }
  
  public function setModelVersion($modelVersion)
  {
    $this->modelVersion = $modelVersion;
  }
  
  public function getModelVersion()
  {
    return $this->modelVersion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTrainingStartTime($trainingStartTime)
  {
    $this->trainingStartTime = $trainingStartTime;
  }
  
  public function getTrainingStartTime()
  {
    return $this->trainingStartTime;
  }
}


class_alias(GoogleCloudDiscoveryengineV1CustomTuningModel::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1CustomTuningModel');
