<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2alphaModelModelFeaturesConfig extends \Google\Model
{
  protected $frequentlyBoughtTogetherConfigType = GoogleCloudRetailV2alphaModelFrequentlyBoughtTogetherFeaturesConfig::class;
  protected $frequentlyBoughtTogetherConfigDataType = '';

  
  public function setFrequentlyBoughtTogetherConfig(GoogleCloudRetailV2alphaModelFrequentlyBoughtTogetherFeaturesConfig $frequentlyBoughtTogetherConfig)
  {
    $this->frequentlyBoughtTogetherConfig = $frequentlyBoughtTogetherConfig;
  }
  
  public function getFrequentlyBoughtTogetherConfig()
  {
    return $this->frequentlyBoughtTogetherConfig;
  }
}


class_alias(GoogleCloudRetailV2alphaModelModelFeaturesConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2alphaModelModelFeaturesConfig');
