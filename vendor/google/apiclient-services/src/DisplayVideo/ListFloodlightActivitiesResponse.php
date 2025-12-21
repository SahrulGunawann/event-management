<?php


namespace Google\Service\DisplayVideo;

class ListFloodlightActivitiesResponse extends \Google\Collection
{
  protected $collection_key = 'floodlightActivities';
  protected $floodlightActivitiesType = FloodlightActivity::class;
  protected $floodlightActivitiesDataType = 'array';
  
  public $nextPageToken;

  
  public function setFloodlightActivities($floodlightActivities)
  {
    $this->floodlightActivities = $floodlightActivities;
  }
  
  public function getFloodlightActivities()
  {
    return $this->floodlightActivities;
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


class_alias(ListFloodlightActivitiesResponse::class, 'Google_Service_DisplayVideo_ListFloodlightActivitiesResponse');
