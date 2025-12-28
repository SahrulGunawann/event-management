<?php


namespace Google\Service\Monitoring;

class ListGroupMembersResponse extends \Google\Collection
{
  protected $collection_key = 'members';
  protected $membersType = MonitoredResource::class;
  protected $membersDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setMembers($members)
  {
    $this->members = $members;
  }
  
  public function getMembers()
  {
    return $this->members;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListGroupMembersResponse::class, 'Google_Service_Monitoring_ListGroupMembersResponse');
