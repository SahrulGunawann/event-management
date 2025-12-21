<?php


namespace Google\Service\FirebaseDynamicLinks;

class DynamicLinkInfo extends \Google\Model
{
  protected $analyticsInfoType = AnalyticsInfo::class;
  protected $analyticsInfoDataType = '';
  protected $androidInfoType = AndroidInfo::class;
  protected $androidInfoDataType = '';
  protected $desktopInfoType = DesktopInfo::class;
  protected $desktopInfoDataType = '';
  
  public $domainUriPrefix;
  
  public $dynamicLinkDomain;
  protected $iosInfoType = IosInfo::class;
  protected $iosInfoDataType = '';
  
  public $link;
  protected $navigationInfoType = NavigationInfo::class;
  protected $navigationInfoDataType = '';
  protected $socialMetaTagInfoType = SocialMetaTagInfo::class;
  protected $socialMetaTagInfoDataType = '';

  
  public function setAnalyticsInfo(AnalyticsInfo $analyticsInfo)
  {
    $this->analyticsInfo = $analyticsInfo;
  }
  
  public function getAnalyticsInfo()
  {
    return $this->analyticsInfo;
  }
  
  public function setAndroidInfo(AndroidInfo $androidInfo)
  {
    $this->androidInfo = $androidInfo;
  }
  
  public function getAndroidInfo()
  {
    return $this->androidInfo;
  }
  
  public function setDesktopInfo(DesktopInfo $desktopInfo)
  {
    $this->desktopInfo = $desktopInfo;
  }
  
  public function getDesktopInfo()
  {
    return $this->desktopInfo;
  }
  
  public function setDomainUriPrefix($domainUriPrefix)
  {
    $this->domainUriPrefix = $domainUriPrefix;
  }
  
  public function getDomainUriPrefix()
  {
    return $this->domainUriPrefix;
  }
  
  public function setDynamicLinkDomain($dynamicLinkDomain)
  {
    $this->dynamicLinkDomain = $dynamicLinkDomain;
  }
  
  public function getDynamicLinkDomain()
  {
    return $this->dynamicLinkDomain;
  }
  
  public function setIosInfo(IosInfo $iosInfo)
  {
    $this->iosInfo = $iosInfo;
  }
  
  public function getIosInfo()
  {
    return $this->iosInfo;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setNavigationInfo(NavigationInfo $navigationInfo)
  {
    $this->navigationInfo = $navigationInfo;
  }
  
  public function getNavigationInfo()
  {
    return $this->navigationInfo;
  }
  
  public function setSocialMetaTagInfo(SocialMetaTagInfo $socialMetaTagInfo)
  {
    $this->socialMetaTagInfo = $socialMetaTagInfo;
  }
  
  public function getSocialMetaTagInfo()
  {
    return $this->socialMetaTagInfo;
  }
}


class_alias(DynamicLinkInfo::class, 'Google_Service_FirebaseDynamicLinks_DynamicLinkInfo');
