<?php


namespace Google\Service\Dfareporting;

class AdvertiserGroupsListResponse extends \Google\Collection
{
  protected $collection_key = 'advertiserGroups';
  protected $advertiserGroupsType = AdvertiserGroup::class;
  protected $advertiserGroupsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setAdvertiserGroups($advertiserGroups)
  {
    $this->advertiserGroups = $advertiserGroups;
  }
  
  public function getAdvertiserGroups()
  {
    return $this->advertiserGroups;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(AdvertiserGroupsListResponse::class, 'Google_Service_Dfareporting_AdvertiserGroupsListResponse');
