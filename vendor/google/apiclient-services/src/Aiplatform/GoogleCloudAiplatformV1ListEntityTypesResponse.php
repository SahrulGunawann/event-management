<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListEntityTypesResponse extends \Google\Collection
{
  protected $collection_key = 'entityTypes';
  protected $entityTypesType = GoogleCloudAiplatformV1EntityType::class;
  protected $entityTypesDataType = 'array';
  
  public $nextPageToken;

  
  public function setEntityTypes($entityTypes)
  {
    $this->entityTypes = $entityTypes;
  }
  
  public function getEntityTypes()
  {
    return $this->entityTypes;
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


class_alias(GoogleCloudAiplatformV1ListEntityTypesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListEntityTypesResponse');
