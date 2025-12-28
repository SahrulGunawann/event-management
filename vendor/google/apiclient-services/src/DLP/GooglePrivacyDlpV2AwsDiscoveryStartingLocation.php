<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2AwsDiscoveryStartingLocation extends \Google\Model
{
  
  public $accountId;
  
  public $allAssetInventoryAssets;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAllAssetInventoryAssets($allAssetInventoryAssets)
  {
    $this->allAssetInventoryAssets = $allAssetInventoryAssets;
  }
  
  public function getAllAssetInventoryAssets()
  {
    return $this->allAssetInventoryAssets;
  }
}


class_alias(GooglePrivacyDlpV2AwsDiscoveryStartingLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2AwsDiscoveryStartingLocation');
