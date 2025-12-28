<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1PurchasableSku extends \Google\Model
{
  protected $skuType = GoogleCloudChannelV1Sku::class;
  protected $skuDataType = '';

  
  public function setSku(GoogleCloudChannelV1Sku $sku)
  {
    $this->sku = $sku;
  }
  
  public function getSku()
  {
    return $this->sku;
  }
}


class_alias(GoogleCloudChannelV1PurchasableSku::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1PurchasableSku');
