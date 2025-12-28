<?php


namespace Google\Service\Dfareporting;

class CreativeGroupsListResponse extends \Google\Collection
{
  protected $collection_key = 'creativeGroups';
  protected $creativeGroupsType = CreativeGroup::class;
  protected $creativeGroupsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setCreativeGroups($creativeGroups)
  {
    $this->creativeGroups = $creativeGroups;
  }
  
  public function getCreativeGroups()
  {
    return $this->creativeGroups;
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


class_alias(CreativeGroupsListResponse::class, 'Google_Service_Dfareporting_CreativeGroupsListResponse');
