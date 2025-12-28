<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1RecommendationInsightReference extends \Google\Model
{
  
  public $insight;

  
  public function setInsight($insight)
  {
    $this->insight = $insight;
  }
  
  public function getInsight()
  {
    return $this->insight;
  }
}


class_alias(GoogleCloudRecommenderV1RecommendationInsightReference::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1RecommendationInsightReference');
