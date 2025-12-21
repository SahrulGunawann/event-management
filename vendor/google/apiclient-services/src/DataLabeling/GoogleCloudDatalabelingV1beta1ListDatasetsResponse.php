<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ListDatasetsResponse extends \Google\Collection
{
  protected $collection_key = 'datasets';
  protected $datasetsType = GoogleCloudDatalabelingV1beta1Dataset::class;
  protected $datasetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDatasets($datasets)
  {
    $this->datasets = $datasets;
  }
  
  public function getDatasets()
  {
    return $this->datasets;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ListDatasetsResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ListDatasetsResponse');
