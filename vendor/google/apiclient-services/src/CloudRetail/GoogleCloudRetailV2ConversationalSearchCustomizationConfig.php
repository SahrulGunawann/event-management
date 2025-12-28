<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ConversationalSearchCustomizationConfig extends \Google\Model
{
  
  public $catalog;
  protected $intentClassificationConfigType = GoogleCloudRetailV2IntentClassificationConfig::class;
  protected $intentClassificationConfigDataType = '';
  
  public $retailerDisplayName;

  
  public function setCatalog($catalog)
  {
    $this->catalog = $catalog;
  }
  
  public function getCatalog()
  {
    return $this->catalog;
  }
  
  public function setIntentClassificationConfig(GoogleCloudRetailV2IntentClassificationConfig $intentClassificationConfig)
  {
    $this->intentClassificationConfig = $intentClassificationConfig;
  }
  
  public function getIntentClassificationConfig()
  {
    return $this->intentClassificationConfig;
  }
  
  public function setRetailerDisplayName($retailerDisplayName)
  {
    $this->retailerDisplayName = $retailerDisplayName;
  }
  
  public function getRetailerDisplayName()
  {
    return $this->retailerDisplayName;
  }
}


class_alias(GoogleCloudRetailV2ConversationalSearchCustomizationConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ConversationalSearchCustomizationConfig');
