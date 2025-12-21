<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListEndpointsResponse extends \Google\Collection
{
  protected $collection_key = 'endpoints';
  protected $endpointsType = GoogleCloudAiplatformV1Endpoint::class;
  protected $endpointsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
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


class_alias(GoogleCloudAiplatformV1ListEndpointsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListEndpointsResponse');
