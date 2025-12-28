<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageClassificationInputs extends \Google\Model
{
  
  public const MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const MODEL_TYPE_CLOUD = 'CLOUD';
  
  public const MODEL_TYPE_CLOUD_1 = 'CLOUD_1';
  
  public const MODEL_TYPE_MOBILE_TF_LOW_LATENCY_1 = 'MOBILE_TF_LOW_LATENCY_1';
  
  public const MODEL_TYPE_MOBILE_TF_VERSATILE_1 = 'MOBILE_TF_VERSATILE_1';
  
  public const MODEL_TYPE_MOBILE_TF_HIGH_ACCURACY_1 = 'MOBILE_TF_HIGH_ACCURACY_1';
  
  public const MODEL_TYPE_EFFICIENTNET = 'EFFICIENTNET';
  
  public const MODEL_TYPE_MAXVIT = 'MAXVIT';
  
  public const MODEL_TYPE_VIT = 'VIT';
  
  public const MODEL_TYPE_COCA = 'COCA';
  
  public $baseModelId;
  
  public $budgetMilliNodeHours;
  
  public $disableEarlyStopping;
  
  public $modelType;
  
  public $multiLabel;
  protected $tunableParameterType = GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutomlImageTrainingTunableParameter::class;
  protected $tunableParameterDataType = '';
  
  public $uptrainBaseModelId;

  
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
  
  public function setMultiLabel($multiLabel)
  {
    $this->multiLabel = $multiLabel;
  }
  
  public function getMultiLabel()
  {
    return $this->multiLabel;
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


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageClassificationInputs::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionAutoMlImageClassificationInputs');
