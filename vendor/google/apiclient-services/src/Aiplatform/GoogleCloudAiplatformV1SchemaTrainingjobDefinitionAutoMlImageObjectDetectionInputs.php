<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageObjectDetectionInputs extends \Google\Model
{
  
  public const MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const MODEL_TYPE_CLOUD_HIGH_ACCURACY_1 = 'CLOUD_HIGH_ACCURACY_1';
  
  public const MODEL_TYPE_CLOUD_LOW_LATENCY_1 = 'CLOUD_LOW_LATENCY_1';
  
  public const MODEL_TYPE_CLOUD_1 = 'CLOUD_1';
  
  public const MODEL_TYPE_MOBILE_TF_LOW_LATENCY_1 = 'MOBILE_TF_LOW_LATENCY_1';
  
  public const MODEL_TYPE_MOBILE_TF_VERSATILE_1 = 'MOBILE_TF_VERSATILE_1';
  
  public const MODEL_TYPE_MOBILE_TF_HIGH_ACCURACY_1 = 'MOBILE_TF_HIGH_ACCURACY_1';
  
  public const MODEL_TYPE_CLOUD_STREAMING_1 = 'CLOUD_STREAMING_1';
  
  public const MODEL_TYPE_SPINENET = 'SPINENET';
  
  public const MODEL_TYPE_YOLO = 'YOLO';
  
  public $budgetMilliNodeHours;
  
  public $disableEarlyStopping;
  
  public $modelType;
  protected $tunableParameterType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutomlImageTrainingTunableParameter::class;
  protected $tunableParameterDataType = '';
  
  public $uptrainBaseModelId;

  
  public function setBudgetMilliNodeHours($budgetMilliNodeHours)
  {
    $this->budgetMilliNodeHours = $budgetMilliNodeHours;
  }
  
  public function getBudgetMilliNodeHours()
  {
    return $this->budgetMilliNodeHours;
  }
  
  public function setDisableEarlyStopping($disableEarlyStopping)
  {
    $this->disableEarlyStopping = $disableEarlyStopping;
  }
  
  public function getDisableEarlyStopping()
  {
    return $this->disableEarlyStopping;
  }
  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
  
  public function setTunableParameter(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutomlImageTrainingTunableParameter $tunableParameter)
  {
    $this->tunableParameter = $tunableParameter;
  }
  
  public function getTunableParameter()
  {
    return $this->tunableParameter;
  }
  
  public function setUptrainBaseModelId($uptrainBaseModelId)
  {
    $this->uptrainBaseModelId = $uptrainBaseModelId;
  }
  
  public function getUptrainBaseModelId()
  {
    return $this->uptrainBaseModelId;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageObjectDetectionInputs::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageObjectDetectionInputs');
