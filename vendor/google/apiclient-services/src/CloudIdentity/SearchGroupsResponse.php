<?php


namespace Google\Service\CloudIdentity;

class SearchGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'groups';
  protected $groupsType = Group::class;
  protected $groupsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(SearchGroupsResponse::class, 'Google_Service_CloudIdentity_SearchGroupsResponse');
