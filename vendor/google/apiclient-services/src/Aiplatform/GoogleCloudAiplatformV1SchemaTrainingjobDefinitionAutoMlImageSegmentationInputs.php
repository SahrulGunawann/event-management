<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageSegmentationInputs extends \Google\Model
{
  
  public const MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const MODEL_TYPE_CLOUD_HIGH_ACCURACY_1 = 'CLOUD_HIGH_ACCURACY_1';
  
  public const MODEL_TYPE_CLOUD_LOW_ACCURACY_1 = 'CLOUD_LOW_ACCURACY_1';
  
  public const MODEL_TYPE_MOBILE_TF_LOW_LATENCY_1 = 'MOBILE_TF_LOW_LATENCY_1';
  
  public $baseModelId;
  
  public $budgetMilliNodeHours;
  
  public $modelType;

  
  public function setBaseModelId($baseModelId)
  {
    $this->baseModelId = $baseModelId;
  }
  
  public function getBaseModelId()
  {
    return $this->baseModelId;
  }
  
  public function setBudgetMilliNodeHours($budgetMilliNodeHours)
  {
    $this->budgetMilliNodeHours = $budgetMilliNodeHours;
  }
  
  public function getBudgetMilliNodeHours()
  {
    return $this->budgetMilliNodeHours;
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


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageSegmentationInputs::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageSegmentationInputs');
