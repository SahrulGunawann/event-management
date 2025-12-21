<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListContextsResponse extends \Google\Collection
{
  protected $collection_key = 'contexts';
  protected $contextsType = GoogleCloudAiplatformV1Context::class;
  protected $contextsDataType = 'array';
  
  public $nextPageToken;

  
  public function setContexts($contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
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


class_alias(GoogleCloudAiplatformV1ListContextsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListContextsResponse');
