<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1TransferableSku extends \Google\Model
{
  protected $legacySkuType = GoogleCloudChannelV1Sku::class;
  protected $legacySkuDataType = '';
  protected $skuType = GoogleCloudChannelV1Sku::class;
  protected $skuDataType = '';
  protected $transferEligibilityType = GoogleCloudChannelV1TransferEligibility::class;
  protected $transferEligibilityDataType = '';

  
  public function setLegacySku(GoogleCloudChannelV1Sku $legacySku)
  {
    $this->legacySku = $legacySku;
  }
  
  public function getLegacySku()
  {
    return $this->legacySku;
  }
  
  public function setSku(GoogleCloudChannelV1Sku $sku)
  {
    $this->sku = $sku;
  }
  
  public function getSku()
  {
    return $this->sku;
  }
  
  public function setTransferEligibility(GoogleCloudChannelV1TransferEligibility $transferEligibility)
  {
    $this->transferEligibility = $transferEligibility;
  }
  
  public function getTransferEligibility()
  {
    return $this->transferEligibility;
  }
}


class_alias(GoogleCloudChannelV1TransferableSku::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1TransferableSku');
