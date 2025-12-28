<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MigrateResourceRequestMigrateDataLabelingDatasetConfig extends \Google\Collection
{
  protected $collection_key = 'migrateDataLabelingAnnotatedDatasetConfigs';
  
  public $dataset;
  
  public $datasetDisplayName;
  protected $migrateDataLabelingAnnotatedDatasetConfigsType = GoogleCloudAiplatformV1MigrateResourceRequestMigrateDataLabelingDatasetConfigMigrateDataLabelingAnnotatedDatasetConfig::class;
  protected $migrateDataLabelingAnnotatedDatasetConfigsDataType = 'array';

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setDatasetDisplayName($datasetDisplayName)
  {
    $this->datasetDisplayName = $datasetDisplayName;
  }
  
  public function getDatasetDisplayName()
  {
    return $this->datasetDisplayName;
  }
  
  public function setMigrateDataLabelingAnnotatedDatasetConfigs($migrateDataLabelingAnnotatedDatasetConfigs)
  {
    $this->migrateDataLabelingAnnotatedDatasetConfigs = $migrateDataLabelingAnnotatedDatasetConfigs;
  }
  
  public function getMigrateDataLabelingAnnotatedDatasetConfigs()
  {
    return $this->migrateDataLabelingAnnotatedDatasetConfigs;
  }
}


class_alias(GoogleCloudAiplatformV1MigrateResourceRequestMigrateDataLabelingDatasetConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MigrateResourceRequestMigrateDataLabelingDatasetConfig');
