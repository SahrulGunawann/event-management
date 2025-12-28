<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1ListClientStatesResponse extends \Google\Collection
{
  protected $collection_key = 'clientStates';
  protected $clientStatesType = GoogleAppsCloudidentityDevicesV1ClientState::class;
  protected $clientStatesDataType = 'array';
  
  public $nextPageToken;

  
  public function setClientStates($clientStates)
  {
    $this->clientStates = $clientStates;
  }
  
  public function getClientStates()
  {
    return $this->clientStates;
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


class_alias(GoogleAppsCloudidentityDevicesV1ListClientStatesResponse::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1ListClientStatesResponse');
