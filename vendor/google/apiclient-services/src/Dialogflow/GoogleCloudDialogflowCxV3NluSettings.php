<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3NluSettings extends \Google\Model
{
  
  public const MODEL_TRAINING_MODE_MODEL_TRAINING_MODE_UNSPECIFIED = 'MODEL_TRAINING_MODE_UNSPECIFIED';
  
  public const MODEL_TRAINING_MODE_MODEL_TRAINING_MODE_AUTOMATIC = 'MODEL_TRAINING_MODE_AUTOMATIC';
  
  public const MODEL_TRAINING_MODE_MODEL_TRAINING_MODE_MANUAL = 'MODEL_TRAINING_MODE_MANUAL';
  
  public const MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const MODEL_TYPE_MODEL_TYPE_STANDARD = 'MODEL_TYPE_STANDARD';
  
  public const MODEL_TYPE_MODEL_TYPE_ADVANCED = 'MODEL_TYPE_ADVANCED';
  
  public $classificationThreshold;
  
  public $modelTrainingMode;
  
  public $modelType;

  
  public function setClassificationThreshold($classificationThreshold)
  {
    $this->classificationThreshold = $classificationThreshold;
  }
  
  public function getClassificationThreshold()
  {
    return $this->classificationThreshold;
  }
  
  public function setModelTrainingMode($modelTrainingMode)
  {
    $this->modelTrainingMode = $modelTrainingMode;
  }
  
  public function getModelTrainingMode()
  {
    return $this->modelTrainingMode;
  }
  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
}


class_alias(GoogleCloudDialogflowCxV3NluSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3NluSettings');
