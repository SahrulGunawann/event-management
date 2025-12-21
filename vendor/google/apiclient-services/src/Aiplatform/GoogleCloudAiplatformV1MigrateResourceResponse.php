<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MigrateResourceResponse extends \Google\Model
{
  
  public $dataset;
  protected $migratableResourceType = GoogleCloudAiplatformV1MigratableResource::class;
  protected $migratableResourceDataType = '';
  
  public $model;

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setMigratableResource(GoogleCloudAiplatformV1MigratableResource $migratableResource)
  {
    $this->migratableResource = $migratableResource;
  }
  
  public function getMigratableResource()
  {
    return $this->migratableResource;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(GoogleCloudAiplatformV1MigrateResourceResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MigrateResourceResponse');
