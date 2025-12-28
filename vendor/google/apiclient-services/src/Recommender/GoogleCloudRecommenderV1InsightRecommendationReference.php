<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1InsightRecommendationReference extends \Google\Model
{
  
  public $recommendation;

  
  public function setRecommendation($recommendation)
  {
    $this->recommendation = $recommendation;
  }
  
  public function getRecommendation()
  {
    return $this->recommendation;
  }
}


class_alias(GoogleCloudRecommenderV1InsightRecommendationReference::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1InsightRecommendationReference');
