<?php


namespace Google\Service\Networkconnectivity;

class ListRemoteTransportProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $remoteTransportProfilesType = RemoteTransportProfile::class;
  protected $remoteTransportProfilesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRemoteTransportProfiles($remoteTransportProfiles)
  {
    $this->remoteTransportProfiles = $remoteTransportProfiles;
  }
  
  public function getRemoteTransportProfiles()
  {
    return $this->remoteTransportProfiles;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListRemoteTransportProfilesResponse::class, 'Google_Service_Networkconnectivity_ListRemoteTransportProfilesResponse');
