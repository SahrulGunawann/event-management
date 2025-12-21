<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1PurgeUserEventsResponse extends \Google\Collection
{
  protected $collection_key = 'userEventsSample';
  
  public $purgedEventsCount;
  protected $userEventsSampleType = GoogleCloudRecommendationengineV1beta1UserEvent::class;
  protected $userEventsSampleDataType = 'array';

  
  public function setPurgedEventsCount($purgedEventsCount)
  {
    $this->purgedEventsCount = $purgedEventsCount;
  }
  
  public function getPurgedEventsCount()
  {
    return $this->purgedEventsCount;
  }
  
  public function setUserEventsSample($userEventsSample)
  {
    $this->userEventsSample = $userEventsSample;
  }
  
  public function getUserEventsSample()
  {
    return $this->userEventsSample;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1PurgeUserEventsResponse::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1PurgeUserEventsResponse');
