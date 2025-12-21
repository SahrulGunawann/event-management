<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MigratableResourceAutomlDataset extends \Google\Model
{
  
  public $dataset;
  
  public $datasetDisplayName;

  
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
}


class_alias(GoogleCloudAiplatformV1MigratableResourceAutomlDataset::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MigratableResourceAutomlDataset');
