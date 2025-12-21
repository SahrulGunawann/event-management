<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CopyModelResponse extends \Google\Model
{
  
  public $model;
  
  public $modelVersionId;

  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setModelVersionId($modelVersionId)
  {
    $this->modelVersionId = $modelVersionId;
  }
  
  public function getModelVersionId()
  {
    return $this->modelVersionId;
  }
}


class_alias(GoogleCloudAiplatformV1CopyModelResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CopyModelResponse');
