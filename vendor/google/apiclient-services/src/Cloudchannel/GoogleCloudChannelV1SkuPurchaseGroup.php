<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1SkuPurchaseGroup extends \Google\Collection
{
  protected $collection_key = 'skus';
  protected $billingAccountPurchaseInfosType = GoogleCloudChannelV1BillingAccountPurchaseInfo::class;
  protected $billingAccountPurchaseInfosDataType = 'array';
  
  public $skus;

  
  public function setBillingAccountPurchaseInfos($billingAccountPurchaseInfos)
  {
    $this->billingAccountPurchaseInfos = $billingAccountPurchaseInfos;
  }
  
  public function getBillingAccountPurchaseInfos()
  {
    return $this->billingAccountPurchaseInfos;
  }
  
  public function setSkus($skus)
  {
    $this->skus = $skus;
  }
  
  public function getSkus()
  {
    return $this->skus;
  }
}


class_alias(GoogleCloudChannelV1SkuPurchaseGroup::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1SkuPurchaseGroup');
