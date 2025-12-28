<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListDatasetsResponse extends \Google\Collection
{
  protected $collection_key = 'datasets';
  protected $datasetsType = GoogleCloudAiplatformV1Dataset::class;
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


class_alias(GoogleCloudAiplatformV1ListDatasetsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListDatasetsResponse');
