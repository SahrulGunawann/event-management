<?php


namespace Google\Service\Dfareporting;

class DeepLink extends \Google\Collection
{
  protected $collection_key = 'remarketingListIds';
  
  public $appUrl;
  
  public $fallbackUrl;
  
  public $kind;
  protected $mobileAppType = MobileApp::class;
  protected $mobileAppDataType = '';
  
  public $remarketingListIds;

  
  public function setAppUrl($appUrl)
  {
    $this->appUrl = $appUrl;
  }
  
  public function getAppUrl()
  {
    return $this->appUrl;
  }
  
  public function setFallbackUrl($fallbackUrl)
  {
    $this->fallbackUrl = $fallbackUrl;
  }
  
  public function getFallbackUrl()
  {
    return $this->fallbackUrl;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMobileApp(MobileApp $mobileApp)
  {
    $this->mobileApp = $mobileApp;
  }
  
  public function getMobileApp()
  {
    return $this->mobileApp;
  }
  
  public function setRemarketingListIds($remarketingListIds)
  {
    $this->remarketingListIds = $remarketingListIds;
  }
  
  public function getRemarketingListIds()
  {
    return $this->remarketingListIds;
  }
}


class_alias(DeepLink::class, 'Google_Service_Dfareporting_DeepLink');
