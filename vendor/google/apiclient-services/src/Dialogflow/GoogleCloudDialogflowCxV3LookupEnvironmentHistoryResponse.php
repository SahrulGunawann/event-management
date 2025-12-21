<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3LookupEnvironmentHistoryResponse extends \Google\Collection
{
  protected $collection_key = 'environments';
  protected $environmentsType = GoogleCloudDialogflowCxV3Environment::class;
  protected $environmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEnvironments($environments)
  {
    $this->environments = $environments;
  }
  
  public function getEnvironments()
  {
    return $this->environments;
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


class_alias(GoogleCloudDialogflowCxV3LookupEnvironmentHistoryResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3LookupEnvironmentHistoryResponse');
