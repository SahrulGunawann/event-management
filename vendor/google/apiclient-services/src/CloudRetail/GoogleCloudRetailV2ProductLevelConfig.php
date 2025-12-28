<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ProductLevelConfig extends \Google\Model
{
  
  public $ingestionProductType;
  
  public $merchantCenterProductIdField;

  
  public function setIngestionProductType($ingestionProductType)
  {
    $this->ingestionProductType = $ingestionProductType;
  }
  
  public function getIngestionProductType()
  {
    return $this->ingestionProductType;
  }
  
  public function setMerchantCenterProductIdField($merchantCenterProductIdField)
  {
    $this->merchantCenterProductIdField = $merchantCenterProductIdField;
  }
  
  public function getMerchantCenterProductIdField()
  {
    return $this->merchantCenterProductIdField;
  }
}


class_alias(GoogleCloudRetailV2ProductLevelConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ProductLevelConfig');
