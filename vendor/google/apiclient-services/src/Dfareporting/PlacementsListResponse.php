<?php


namespace Google\Service\Dfareporting;

class PlacementsListResponse extends \Google\Collection
{
  protected $collection_key = 'placements';
  
  public $kind;
  
  public $nextPageToken;
  protected $placementsType = Placement::class;
  protected $placementsDataType = 'array';

  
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
  
  public function setPlacements($placements)
  {
    $this->placements = $placements;
  }
  
  public function getPlacements()
  {
    return $this->placements;
  }
}


class_alias(PlacementsListResponse::class, 'Google_Service_Dfareporting_PlacementsListResponse');
