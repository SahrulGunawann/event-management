<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ProvisionedService extends \Google\Model
{
  
  public $productId;
  
  public $provisioningId;
  
  public $skuId;

  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
  
  public function setProvisioningId($provisioningId)
  {
    $this->provisioningId = $provisioningId;
  }
  
  public function getProvisioningId()
  {
    return $this->provisioningId;
  }
  
  public function setSkuId($skuId)
  {
    $this->skuId = $skuId;
  }
  
  public function getSkuId()
  {
    return $this->skuId;
  }
}


class_alias(GoogleCloudChannelV1ProvisionedService::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ProvisionedService');
