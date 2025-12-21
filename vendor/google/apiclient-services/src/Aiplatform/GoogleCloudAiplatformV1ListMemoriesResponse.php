<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListMemoriesResponse extends \Google\Collection
{
  protected $collection_key = 'memories';
  protected $memoriesType = GoogleCloudAiplatformV1Memory::class;
  protected $memoriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setMemories($memories)
  {
    $this->memories = $memories;
  }
  
  public function getMemories()
  {
    return $this->memories;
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


class_alias(GoogleCloudAiplatformV1ListMemoriesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListMemoriesResponse');
