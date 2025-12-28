<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListDatasetsResponse extends \Google\Collection
{
  protected $collection_key = 'datasets';
  protected $datasetsType = GoogleCloudContactcenterinsightsV1Dataset::class;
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


class_alias(GoogleCloudContactcenterinsightsV1ListDatasetsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListDatasetsResponse');
