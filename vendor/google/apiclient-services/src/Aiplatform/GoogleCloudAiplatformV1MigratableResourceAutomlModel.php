<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MigratableResourceAutomlModel extends \Google\Model
{
  
  public $model;
  
  public $modelDisplayName;

  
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
}


class_alias(GoogleCloudAiplatformV1MigratableResourceAutomlModel::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MigratableResourceAutomlModel');
