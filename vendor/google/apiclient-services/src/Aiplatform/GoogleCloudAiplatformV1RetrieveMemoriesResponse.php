<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrieveMemoriesResponse extends \Google\Collection
{
  protected $collection_key = 'retrievedMemories';
  
  public $nextPageToken;
  protected $retrievedMemoriesType = GoogleCloudAiplatformV1RetrieveMemoriesResponseRetrievedMemory::class;
  protected $retrievedMemoriesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRetrievedMemories($retrievedMemories)
  {
    $this->retrievedMemories = $retrievedMemories;
  }
  
  public function getRetrievedMemories()
  {
    return $this->retrievedMemories;
  }
}


class_alias(GoogleCloudAiplatformV1RetrieveMemoriesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrieveMemoriesResponse');
