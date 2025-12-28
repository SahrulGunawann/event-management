<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1alphaRejoinCatalogResponse extends \Google\Model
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


class_alias(GoogleCloudRecommendationengineV1alphaRejoinCatalogResponse::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1alphaRejoinCatalogResponse');
