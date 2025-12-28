<?php


namespace Google\Service\DatabaseMigrationService;

class ListConnectionProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $connectionProfilesType = ConnectionProfile::class;
  protected $connectionProfilesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setConnectionProfiles($connectionProfiles)
  {
    $this->connectionProfiles = $connectionProfiles;
  }
  
  public function getConnectionProfiles()
  {
    return $this->connectionProfiles;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListConnectionProfilesResponse::class, 'Google_Service_DatabaseMigrationService_ListConnectionProfilesResponse');
