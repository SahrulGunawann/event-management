<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PredictResponse extends \Google\Collection
{
  protected $collection_key = 'predictions';
  
  public $deployedModelId;
  
  public $metadata;
  
  public $model;
  
  public $modelDisplayName;
  
  public $modelVersionId;
  
  public $predictions;

  
  public function setDeployedModelId($deployedModelId)
  {
    $this->deployedModelId = $deployedModelId;
  }
  
  public function getDeployedModelId()
  {
    return $this->deployedModelId;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setModelDisplayName($modelDisplayName)
  {
    $this->modelDisplayName = $modelDisplayName;
  }
  
  public function getModelDisplayName()
  {
    return $this->modelDisplayName;
  }
  
  public function setModelVersionId($modelVersionId)
  {
    $this->modelVersionId = $modelVersionId;
  }
  
  public function getModelVersionId()
  {
    return $this->modelVersionId;
  }
  
  public function setPredictions($predictions)
  {
    $this->predictions = $predictions;
  }
  
  public function getPredictions()
  {
    return $this->predictions;
  }
}


class_alias(GoogleCloudAiplatformV1PredictResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PredictResponse');
