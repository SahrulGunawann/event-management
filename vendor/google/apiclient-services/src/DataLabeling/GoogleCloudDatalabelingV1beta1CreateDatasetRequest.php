<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1CreateDatasetRequest extends \Google\Model
{
  protected $datasetType = GoogleCloudDatalabelingV1beta1Dataset::class;
  protected $datasetDataType = '';

  
  public function setDataset(GoogleCloudDatalabelingV1beta1Dataset $dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1CreateDatasetRequest::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1CreateDatasetRequest');
