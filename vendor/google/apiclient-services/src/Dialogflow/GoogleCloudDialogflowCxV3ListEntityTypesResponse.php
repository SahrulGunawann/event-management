<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListEntityTypesResponse extends \Google\Collection
{
  protected $collection_key = 'entityTypes';
  protected $entityTypesType = GoogleCloudDialogflowCxV3EntityType::class;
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


class_alias(GoogleCloudDialogflowCxV3ListEntityTypesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListEntityTypesResponse');
