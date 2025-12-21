<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2GenerativeQuestionsFeatureConfig extends \Google\Model
{
  
  public $catalog;
  
  public $featureEnabled;
  
  public $minimumProducts;

  
  public function setCatalog($catalog)
  {
    $this->catalog = $catalog;
  }
  
  public function getCatalog()
  {
    return $this->catalog;
  }
  
  public function setFeatureEnabled($featureEnabled)
  {
    $this->featureEnabled = $featureEnabled;
  }
  
  public function getFeatureEnabled()
  {
    return $this->featureEnabled;
  }
  
  public function setMinimumProducts($minimumProducts)
  {
    $this->minimumProducts = $minimumProducts;
  }
  
  public function getMinimumProducts()
  {
    return $this->minimumProducts;
  }
}


class_alias(GoogleCloudRetailV2GenerativeQuestionsFeatureConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2GenerativeQuestionsFeatureConfig');
