<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListAssistantsResponse extends \Google\Collection
{
  protected $collection_key = 'assistants';
  protected $assistantsType = GoogleCloudDiscoveryengineV1Assistant::class;
  protected $assistantsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssistants($assistants)
  {
    $this->assistants = $assistants;
  }
  
  public function getAssistants()
  {
    return $this->assistants;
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


class_alias(GoogleCloudDiscoveryengineV1ListAssistantsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListAssistantsResponse');
