<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MigratableResource extends \Google\Model
{
  protected $automlDatasetType = GoogleCloudAiplatformV1MigratableResourceAutomlDataset::class;
  protected $automlDatasetDataType = '';
  protected $automlModelType = GoogleCloudAiplatformV1MigratableResourceAutomlModel::class;
  protected $automlModelDataType = '';
  protected $dataLabelingDatasetType = GoogleCloudAiplatformV1MigratableResourceDataLabelingDataset::class;
  protected $dataLabelingDatasetDataType = '';
  
  public $lastMigrateTime;
  
  public $lastUpdateTime;
  protected $mlEngineModelVersionType = GoogleCloudAiplatformV1MigratableResourceMlEngineModelVersion::class;
  protected $mlEngineModelVersionDataType = '';

  
  public function setAutomlDataset(GoogleCloudAiplatformV1MigratableResourceAutomlDataset $automlDataset)
  {
    $this->automlDataset = $automlDataset;
  }
  
  public function getAutomlDataset()
  {
    return $this->automlDataset;
  }
  
  public function setAutomlModel(GoogleCloudAiplatformV1MigratableResourceAutomlModel $automlModel)
  {
    $this->automlModel = $automlModel;
  }
  
  public function getAutomlModel()
  {
    return $this->automlModel;
  }
  
  public function setDataLabelingDataset(GoogleCloudAiplatformV1MigratableResourceDataLabelingDataset $dataLabelingDataset)
  {
    $this->dataLabelingDataset = $dataLabelingDataset;
  }
  
  public function getDataLabelingDataset()
  {
    return $this->dataLabelingDataset;
  }
  
  public function setLastMigrateTime($lastMigrateTime)
  {
    $this->lastMigrateTime = $lastMigrateTime;
  }
  
  public function getLastMigrateTime()
  {
    return $this->lastMigrateTime;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setMlEngineModelVersion(GoogleCloudAiplatformV1MigratableResourceMlEngineModelVersion $mlEngineModelVersion)
  {
    $this->mlEngineModelVersion = $mlEngineModelVersion;
  }
  
  public function getMlEngineModelVersion()
  {
    return $this->mlEngineModelVersion;
  }
}


class_alias(GoogleCloudAiplatformV1MigratableResource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MigratableResource');
