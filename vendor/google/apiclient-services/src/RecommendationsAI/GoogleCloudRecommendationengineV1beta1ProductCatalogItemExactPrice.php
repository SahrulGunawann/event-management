<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ProductCatalogItemExactPrice extends \Google\Model
{
  
  public $displayPrice;
  
  public $originalPrice;

  
  public function setDisplayPrice($displayPrice)
  {
    $this->displayPrice = $displayPrice;
  }
  
  public function getDisplayPrice()
  {
    return $this->displayPrice;
  }
  
  public function setOriginalPrice($originalPrice)
  {
    $this->originalPrice = $originalPrice;
  }
  
  public function getOriginalPrice()
  {
    return $this->originalPrice;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1ProductCatalogItemExactPrice::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ProductCatalogItemExactPrice');
