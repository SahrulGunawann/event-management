<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaSearchAds360Link extends \Google\Model
{
  
  public $adsPersonalizationEnabled;
  
  public $advertiserDisplayName;
  
  public $advertiserId;
  
  public $campaignDataSharingEnabled;
  
  public $costDataSharingEnabled;
  
  public $name;
  
  public $siteStatsSharingEnabled;

  
  public function setAdsPersonalizationEnabled($adsPersonalizationEnabled)
  {
    $this->adsPersonalizationEnabled = $adsPersonalizationEnabled;
  }
  
  public function getAdsPersonalizationEnabled()
  {
    return $this->adsPersonalizationEnabled;
  }
  
  public function setAdvertiserDisplayName($advertiserDisplayName)
  {
    $this->advertiserDisplayName = $advertiserDisplayName;
  }
  
  public function getAdvertiserDisplayName()
  {
    return $this->advertiserDisplayName;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setCampaignDataSharingEnabled($campaignDataSharingEnabled)
  {
    $this->campaignDataSharingEnabled = $campaignDataSharingEnabled;
  }
  
  public function getCampaignDataSharingEnabled()
  {
    return $this->campaignDataSharingEnabled;
  }
  
  public function setCostDataSharingEnabled($costDataSharingEnabled)
  {
    $this->costDataSharingEnabled = $costDataSharingEnabled;
  }
  
  public function getCostDataSharingEnabled()
  {
    return $this->costDataSharingEnabled;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSiteStatsSharingEnabled($siteStatsSharingEnabled)
  {
    $this->siteStatsSharingEnabled = $siteStatsSharingEnabled;
  }
  
  public function getSiteStatsSharingEnabled()
  {
    return $this->siteStatsSharingEnabled;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaSearchAds360Link::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaSearchAds360Link');
