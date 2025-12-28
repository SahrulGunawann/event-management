<?php


namespace Google\Service\FirebaseDynamicLinks;

class CreateShortDynamicLinkRequest extends \Google\Model
{
  protected $dynamicLinkInfoType = DynamicLinkInfo::class;
  protected $dynamicLinkInfoDataType = '';
  
  public $longDynamicLink;
  
  public $sdkVersion;
  protected $suffixType = Suffix::class;
  protected $suffixDataType = '';

  
  public function setDynamicLinkInfo(DynamicLinkInfo $dynamicLinkInfo)
  {
    $this->dynamicLinkInfo = $dynamicLinkInfo;
  }
  
  public function getDynamicLinkInfo()
  {
    return $this->dynamicLinkInfo;
  }
  
  public function setLongDynamicLink($longDynamicLink)
  {
    $this->longDynamicLink = $longDynamicLink;
  }
  
  public function getLongDynamicLink()
  {
    return $this->longDynamicLink;
  }
  
  public function setSdkVersion($sdkVersion)
  {
    $this->sdkVersion = $sdkVersion;
  }
  
  public function getSdkVersion()
  {
    return $this->sdkVersion;
  }
  
  public function setSuffix(Suffix $suffix)
  {
    $this->suffix = $suffix;
  }
  
  public function getSuffix()
  {
    return $this->suffix;
  }
}


class_alias(CreateShortDynamicLinkRequest::class, 'Google_Service_FirebaseDynamicLinks_CreateShortDynamicLinkRequest');
