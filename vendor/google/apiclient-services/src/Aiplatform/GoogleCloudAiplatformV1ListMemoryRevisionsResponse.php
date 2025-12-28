<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListMemoryRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'memoryRevisions';
  protected $memoryRevisionsType = GoogleCloudAiplatformV1MemoryRevision::class;
  protected $memoryRevisionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMemoryRevisions($memoryRevisions)
  {
    $this->memoryRevisions = $memoryRevisions;
  }
  
  public function getMemoryRevisions()
  {
    return $this->memoryRevisions;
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


class_alias(GoogleCloudAiplatformV1ListMemoryRevisionsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListMemoryRevisionsResponse');
