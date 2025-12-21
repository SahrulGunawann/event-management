<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1QueryEligibleBillingAccountsResponse extends \Google\Collection
{
  protected $collection_key = 'skuPurchaseGroups';
  protected $skuPurchaseGroupsType = GoogleCloudChannelV1SkuPurchaseGroup::class;
  protected $skuPurchaseGroupsDataType = 'array';

  
  public function setSkuPurchaseGroups($skuPurchaseGroups)
  {
    $this->skuPurchaseGroups = $skuPurchaseGroups;
  }
  
  public function getSkuPurchaseGroups()
  {
    return $this->skuPurchaseGroups;
  }
}


class_alias(GoogleCloudChannelV1QueryEligibleBillingAccountsResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1QueryEligibleBillingAccountsResponse');
