<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AugmentPromptRequestModel extends \Google\Model
{
  
  public $model;
  
  public $modelVersion;

  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setModelVersion($modelVersion)
  {
    $this->modelVersion = $modelVersion;
  }
  
  public function getModelVersion()
  {
    return $this->modelVersion;
  }
}


class_alias(GoogleCloudAiplatformV1AugmentPromptRequestModel::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AugmentPromptRequestModel');
