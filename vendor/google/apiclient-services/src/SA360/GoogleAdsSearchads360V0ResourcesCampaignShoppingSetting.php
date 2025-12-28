<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignShoppingSetting extends \Google\Model
{
  
  public $campaignPriority;
  
  public $enableLocal;
  
  public $feedLabel;
  
  public $merchantId;
  
  public $salesCountry;
  
  public $useVehicleInventory;

  
  public function setCampaignPriority($campaignPriority)
  {
    $this->campaignPriority = $campaignPriority;
  }
  
  public function getCampaignPriority()
  {
    return $this->campaignPriority;
  }
  
  public function setEnableLocal($enableLocal)
  {
    $this->enableLocal = $enableLocal;
  }
  
  public function getEnableLocal()
  {
    return $this->enableLocal;
  }
  
  public function setFeedLabel($feedLabel)
  {
    $this->feedLabel = $feedLabel;
  }
  
  public function getFeedLabel()
  {
    return $this->feedLabel;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setSalesCountry($salesCountry)
  {
    $this->salesCountry = $salesCountry;
  }
  
  public function getSalesCountry()
  {
    return $this->salesCountry;
  }
  
  public function setUseVehicleInventory($useVehicleInventory)
  {
    $this->useVehicleInventory = $useVehicleInventory;
  }
  
  public function getUseVehicleInventory()
  {
    return $this->useVehicleInventory;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaignShoppingSetting::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignShoppingSetting');
