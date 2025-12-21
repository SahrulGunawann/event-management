<?php


namespace Google\Service\Monitoring;

class ListGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'group';
  protected $groupType = Group::class;
  protected $groupDataType = 'array';
  
  public $nextPageToken;

  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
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


class_alias(ListGroupsResponse::class, 'Google_Service_Monitoring_ListGroupsResponse');
