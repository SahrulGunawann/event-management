<?php


namespace Google\Service\NetAppFiles;

class ListHostGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $hostGroupsType = HostGroup::class;
  protected $hostGroupsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setHostGroups($hostGroups)
  {
    $this->hostGroups = $hostGroups;
  }
  
  public function getHostGroups()
  {
    return $this->hostGroups;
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


class_alias(ListHostGroupsResponse::class, 'Google_Service_NetAppFiles_ListHostGroupsResponse');
