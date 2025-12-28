<?php


namespace Google\Service\Dfareporting;

class PlacementGroupsListResponse extends \Google\Collection
{
  protected $collection_key = 'placementGroups';
  
  public $kind;
  
  public $nextPageToken;
  protected $placementGroupsType = PlacementGroup::class;
  protected $placementGroupsDataType = 'array';

  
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
  
  public function setPlacementGroups($placementGroups)
  {
    $this->placementGroups = $placementGroups;
  }
  
  public function getPlacementGroups()
  {
    return $this->placementGroups;
  }
}


class_alias(PlacementGroupsListResponse::class, 'Google_Service_Dfareporting_PlacementGroupsListResponse');
