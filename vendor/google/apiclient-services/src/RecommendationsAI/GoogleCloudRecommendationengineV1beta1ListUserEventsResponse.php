<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ListUserEventsResponse extends \Google\Collection
{
  protected $collection_key = 'userEvents';
  
  public $nextPageToken;
  protected $userEventsType = GoogleCloudRecommendationengineV1beta1UserEvent::class;
  protected $userEventsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUserEvents($userEvents)
  {
    $this->userEvents = $userEvents;
  }
  
  public function getUserEvents()
  {
    return $this->userEvents;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1ListUserEventsResponse::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ListUserEventsResponse');
