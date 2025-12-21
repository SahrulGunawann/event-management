<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1FeatureMapStringList extends \Google\Collection
{
  protected $collection_key = 'value';
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1FeatureMapStringList::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1FeatureMapStringList');
