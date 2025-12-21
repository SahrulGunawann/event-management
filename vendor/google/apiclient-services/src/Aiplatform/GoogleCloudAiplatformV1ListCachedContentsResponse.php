<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListCachedContentsResponse extends \Google\Collection
{
  protected $collection_key = 'cachedContents';
  protected $cachedContentsType = GoogleCloudAiplatformV1CachedContent::class;
  protected $cachedContentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCachedContents($cachedContents)
  {
    $this->cachedContents = $cachedContents;
  }
  
  public function getCachedContents()
  {
    return $this->cachedContents;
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


class_alias(GoogleCloudAiplatformV1ListCachedContentsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListCachedContentsResponse');
