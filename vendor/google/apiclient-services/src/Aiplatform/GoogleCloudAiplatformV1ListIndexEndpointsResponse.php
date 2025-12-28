<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListIndexEndpointsResponse extends \Google\Collection
{
  protected $collection_key = 'indexEndpoints';
  protected $indexEndpointsType = GoogleCloudAiplatformV1IndexEndpoint::class;
  protected $indexEndpointsDataType = 'array';
  
  public $nextPageToken;

  
  public function setIndexEndpoints($indexEndpoints)
  {
    $this->indexEndpoints = $indexEndpoints;
  }
  
  public function getIndexEndpoints()
  {
    return $this->indexEndpoints;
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


class_alias(GoogleCloudAiplatformV1ListIndexEndpointsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListIndexEndpointsResponse');
