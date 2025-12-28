<?php


namespace Google\Service\Dfareporting;

class FloodlightActivityGroupsListResponse extends \Google\Collection
{
  protected $collection_key = 'floodlightActivityGroups';
  protected $floodlightActivityGroupsType = FloodlightActivityGroup::class;
  protected $floodlightActivityGroupsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setFloodlightActivityGroups($floodlightActivityGroups)
  {
    $this->floodlightActivityGroups = $floodlightActivityGroups;
  }
  
  public function getFloodlightActivityGroups()
  {
    return $this->floodlightActivityGroups;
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


class_alias(FloodlightActivityGroupsListResponse::class, 'Google_Service_Dfareporting_FloodlightActivityGroupsListResponse');
