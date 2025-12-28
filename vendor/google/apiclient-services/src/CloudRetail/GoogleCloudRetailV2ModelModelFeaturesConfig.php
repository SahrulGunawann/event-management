<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ModelModelFeaturesConfig extends \Google\Model
{
  protected $frequentlyBoughtTogetherConfigType = GoogleCloudRetailV2ModelFrequentlyBoughtTogetherFeaturesConfig::class;
  protected $frequentlyBoughtTogetherConfigDataType = '';

  
  public function setFrequentlyBoughtTogetherConfig(GoogleCloudRetailV2ModelFrequentlyBoughtTogetherFeaturesConfig $frequentlyBoughtTogetherConfig)
  {
    $this->frequentlyBoughtTogetherConfig = $frequentlyBoughtTogetherConfig;
  }
  
  public function getFrequentlyBoughtTogetherConfig()
  {
    return $this->frequentlyBoughtTogetherConfig;
  }
}


class_alias(GoogleCloudRetailV2ModelModelFeaturesConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ModelModelFeaturesConfig');
