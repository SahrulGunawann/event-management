<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1UserEventInlineSource extends \Google\Collection
{
  protected $collection_key = 'userEvents';
  protected $userEventsType = GoogleCloudRecommendationengineV1beta1UserEvent::class;
  protected $userEventsDataType = 'array';

  
  public function setUserEvents($userEvents)
  {
    $this->userEvents = $userEvents;
  }
  
  public function getUserEvents()
  {
    return $this->userEvents;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1UserEventInlineSource::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1UserEventInlineSource');
