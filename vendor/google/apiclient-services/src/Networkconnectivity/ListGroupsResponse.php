<?php


namespace Google\Service\Networkconnectivity;

class ListGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $groupsType = Group::class;
  protected $groupsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setGroups($groups)
  {
    $this->groups = $groups;
  }
  
  public function getGroups()
  {
    return $this->groups;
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


class_alias(ListGroupsResponse::class, 'Google_Service_Networkconnectivity_ListGroupsResponse');
