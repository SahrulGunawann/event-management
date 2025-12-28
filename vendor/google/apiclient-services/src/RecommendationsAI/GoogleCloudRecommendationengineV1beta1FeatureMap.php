<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1FeatureMap extends \Google\Model
{
  protected $categoricalFeaturesType = GoogleCloudRecommendationengineV1beta1FeatureMapStringList::class;
  protected $categoricalFeaturesDataType = 'map';
  protected $numericalFeaturesType = GoogleCloudRecommendationengineV1beta1FeatureMapFloatList::class;
  protected $numericalFeaturesDataType = 'map';

  
  public function setCategoricalFeatures($categoricalFeatures)
  {
    $this->categoricalFeatures = $categoricalFeatures;
  }
  
  public function getCategoricalFeatures()
  {
    return $this->categoricalFeatures;
  }
  
  public function setNumericalFeatures($numericalFeatures)
  {
    $this->numericalFeatures = $numericalFeatures;
  }
  
  public function getNumericalFeatures()
  {
    return $this->numericalFeatures;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1FeatureMap::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1FeatureMap');
