<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlVideoObjectTrackingInputs extends \Google\Model
{
  
  public const MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const MODEL_TYPE_CLOUD = 'CLOUD';
  
  public const MODEL_TYPE_MOBILE_VERSATILE_1 = 'MOBILE_VERSATILE_1';
  
  public const MODEL_TYPE_MOBILE_CORAL_VERSATILE_1 = 'MOBILE_CORAL_VERSATILE_1';
  
  public const MODEL_TYPE_MOBILE_CORAL_LOW_LATENCY_1 = 'MOBILE_CORAL_LOW_LATENCY_1';
  
  public const MODEL_TYPE_MOBILE_JETSON_VERSATILE_1 = 'MOBILE_JETSON_VERSATILE_1';
  
  public const MODEL_TYPE_MOBILE_JETSON_LOW_LATENCY_1 = 'MOBILE_JETSON_LOW_LATENCY_1';
  
  public $modelType;

  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlVideoObjectTrackingInputs::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlVideoObjectTrackingInputs');
