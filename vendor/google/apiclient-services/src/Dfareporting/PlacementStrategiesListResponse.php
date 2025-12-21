<?php


namespace Google\Service\Dfareporting;

class PlacementStrategiesListResponse extends \Google\Collection
{
  protected $collection_key = 'placementStrategies';
  
  public $kind;
  
  public $nextPageToken;
  protected $placementStrategiesType = PlacementStrategy::class;
  protected $placementStrategiesDataType = 'array';

  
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
  
  public function setPlacementStrategies($placementStrategies)
  {
    $this->placementStrategies = $placementStrategies;
  }
  
  public function getPlacementStrategies()
  {
    return $this->placementStrategies;
  }
}


class_alias(PlacementStrategiesListResponse::class, 'Google_Service_Dfareporting_PlacementStrategiesListResponse');
