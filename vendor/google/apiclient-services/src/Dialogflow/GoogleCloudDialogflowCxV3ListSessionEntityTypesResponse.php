<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListSessionEntityTypesResponse extends \Google\Collection
{
  protected $collection_key = 'sessionEntityTypes';
  
  public $nextPageToken;
  protected $sessionEntityTypesType = GoogleCloudDialogflowCxV3SessionEntityType::class;
  protected $sessionEntityTypesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSessionEntityTypes($sessionEntityTypes)
  {
    $this->sessionEntityTypes = $sessionEntityTypes;
  }
  
  public function getSessionEntityTypes()
  {
    return $this->sessionEntityTypes;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListSessionEntityTypesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListSessionEntityTypesResponse');
