<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignDynamicSearchAdsSetting extends \Google\Model
{
  
  public $domainName;
  
  public $languageCode;
  
  public $useSuppliedUrlsOnly;

  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setUseSuppliedUrlsOnly($useSuppliedUrlsOnly)
  {
    $this->useSuppliedUrlsOnly = $useSuppliedUrlsOnly;
  }
  
  public function getUseSuppliedUrlsOnly()
  {
    return $this->useSuppliedUrlsOnly;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaignDynamicSearchAdsSetting::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignDynamicSearchAdsSetting');
