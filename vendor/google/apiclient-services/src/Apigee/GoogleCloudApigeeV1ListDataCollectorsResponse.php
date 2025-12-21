<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListDataCollectorsResponse extends \Google\Collection
{
  protected $collection_key = 'dataCollectors';
  protected $dataCollectorsType = GoogleCloudApigeeV1DataCollector::class;
  protected $dataCollectorsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataCollectors($dataCollectors)
  {
    $this->dataCollectors = $dataCollectors;
  }
  
  public function getDataCollectors()
  {
    return $this->dataCollectors;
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


class_alias(GoogleCloudApigeeV1ListDataCollectorsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListDataCollectorsResponse');
