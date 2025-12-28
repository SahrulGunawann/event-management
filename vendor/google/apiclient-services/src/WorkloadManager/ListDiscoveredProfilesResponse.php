<?php


namespace Google\Service\WorkloadManager;

class ListDiscoveredProfilesResponse extends \Google\Collection
{
  protected $collection_key = 'workloadProfiles';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $workloadProfilesType = WorkloadProfile::class;
  protected $workloadProfilesDataType = 'array';

  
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
  
  public function setWorkloadProfiles($workloadProfiles)
  {
    $this->workloadProfiles = $workloadProfiles;
  }
  
  public function getWorkloadProfiles()
  {
    return $this->workloadProfiles;
  }
}


class_alias(ListDiscoveredProfilesResponse::class, 'Google_Service_WorkloadManager_ListDiscoveredProfilesResponse');
