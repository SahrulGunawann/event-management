<?php


namespace Google\Service\Dfareporting;

class FloodlightActivitiesListResponse extends \Google\Collection
{
  protected $collection_key = 'floodlightActivities';
  protected $floodlightActivitiesType = FloodlightActivity::class;
  protected $floodlightActivitiesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setFloodlightActivities($floodlightActivities)
  {
    $this->floodlightActivities = $floodlightActivities;
  }
  
  public function getFloodlightActivities()
  {
    return $this->floodlightActivities;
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


class_alias(FloodlightActivitiesListResponse::class, 'Google_Service_Dfareporting_FloodlightActivitiesListResponse');
