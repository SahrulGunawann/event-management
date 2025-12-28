<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1RejoinUserEventsResponse extends \Google\Model
{
  
  public $rejoinedUserEventsCount;

  
  public function setRejoinedUserEventsCount($rejoinedUserEventsCount)
  {
    $this->rejoinedUserEventsCount = $rejoinedUserEventsCount;
  }
  
  public function getRejoinedUserEventsCount()
  {
    return $this->rejoinedUserEventsCount;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1RejoinUserEventsResponse::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1RejoinUserEventsResponse');
