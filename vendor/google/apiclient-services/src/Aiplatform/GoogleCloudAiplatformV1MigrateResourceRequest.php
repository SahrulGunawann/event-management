<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MigrateResourceRequest extends \Google\Model
{
  protected $migrateAutomlDatasetConfigType = GoogleCloudAiplatformV1MigrateResourceRequestMigrateAutomlDatasetConfig::class;
  protected $migrateAutomlDatasetConfigDataType = '';
  protected $migrateAutomlModelConfigType = GoogleCloudAiplatformV1MigrateResourceRequestMigrateAutomlModelConfig::class;
  protected $migrateAutomlModelConfigDataType = '';
  protected $migrateDataLabelingDatasetConfigType = GoogleCloudAiplatformV1MigrateResourceRequestMigrateDataLabelingDatasetConfig::class;
  protected $migrateDataLabelingDatasetConfigDataType = '';
  protected $migrateMlEngineModelVersionConfigType = GoogleCloudAiplatformV1MigrateResourceRequestMigrateMlEngineModelVersionConfig::class;
  protected $migrateMlEngineModelVersionConfigDataType = '';

  
  public function setMigrateAutomlDatasetConfig(GoogleCloudAiplatformV1MigrateResourceRequestMigrateAutomlDatasetConfig $migrateAutomlDatasetConfig)
  {
    $this->migrateAutomlDatasetConfig = $migrateAutomlDatasetConfig;
  }
  
  public function getMigrateAutomlDatasetConfig()
  {
    return $this->migrateAutomlDatasetConfig;
  }
  
  public function setMigrateAutomlModelConfig(GoogleCloudAiplatformV1MigrateResourceRequestMigrateAutomlModelConfig $migrateAutomlModelConfig)
  {
    $this->migrateAutomlModelConfig = $migrateAutomlModelConfig;
  }
  
  public function getMigrateAutomlModelConfig()
  {
    return $this->migrateAutomlModelConfig;
  }
  
  public function setMigrateDataLabelingDatasetConfig(GoogleCloudAiplatformV1MigrateResourceRequestMigrateDataLabelingDatasetConfig $migrateDataLabelingDatasetConfig)
  {
    $this->migrateDataLabelingDatasetConfig = $migrateDataLabelingDatasetConfig;
  }
  
  public function getMigrateDataLabelingDatasetConfig()
  {
    return $this->migrateDataLabelingDatasetConfig;
  }
  
  public function setMigrateMlEngineModelVersionConfig(GoogleCloudAiplatformV1MigrateResourceRequestMigrateMlEngineModelVersionConfig $migrateMlEngineModelVersionConfig)
  {
    $this->migrateMlEngineModelVersionConfig = $migrateMlEngineModelVersionConfig;
  }
  
  public function getMigrateMlEngineModelVersionConfig()
  {
    return $this->migrateMlEngineModelVersionConfig;
  }
}


class_alias(GoogleCloudAiplatformV1MigrateResourceRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MigrateResourceRequest');
