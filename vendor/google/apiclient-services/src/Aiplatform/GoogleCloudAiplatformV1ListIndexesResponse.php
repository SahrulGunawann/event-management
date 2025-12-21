<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListIndexesResponse extends \Google\Collection
{
  protected $collection_key = 'indexes';
  protected $indexesType = GoogleCloudAiplatformV1Index::class;
  protected $indexesDataType = 'array';
  
  public $nextPageToken;

  
  public function setIndexes($indexes)
  {
    $this->indexes = $indexes;
  }
  
  public function getIndexes()
  {
    return $this->indexes;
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


class_alias(GoogleCloudAiplatformV1ListIndexesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListIndexesResponse');
