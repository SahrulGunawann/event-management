<?php


namespace Google\Service\DisplayVideo;

class ListAdGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'adGroups';
  protected $adGroupsType = AdGroup::class;
  protected $adGroupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdGroups($adGroups)
  {
    $this->adGroups = $adGroups;
  }
  
  public function getAdGroups()
  {
    return $this->adGroups;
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


class_alias(ListAdGroupsResponse::class, 'Google_Service_DisplayVideo_ListAdGroupsResponse');
