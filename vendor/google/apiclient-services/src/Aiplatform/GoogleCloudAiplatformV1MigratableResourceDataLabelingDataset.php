<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MigratableResourceDataLabelingDataset extends \Google\Collection
{
  protected $collection_key = 'dataLabelingAnnotatedDatasets';
  protected $dataLabelingAnnotatedDatasetsType = GoogleCloudAiplatformV1MigratableResourceDataLabelingDatasetDataLabelingAnnotatedDataset::class;
  protected $dataLabelingAnnotatedDatasetsDataType = 'array';
  
  public $dataset;
  
  public $datasetDisplayName;

  
  public function setDataLabelingAnnotatedDatasets($dataLabelingAnnotatedDatasets)
  {
    $this->dataLabelingAnnotatedDatasets = $dataLabelingAnnotatedDatasets;
  }
  
  public function getDataLabelingAnnotatedDatasets()
  {
    return $this->dataLabelingAnnotatedDatasets;
  }
  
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


class_alias(GoogleCloudAiplatformV1MigratableResourceDataLabelingDataset::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MigratableResourceDataLabelingDataset');
