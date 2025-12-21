<?php


namespace Google\Service\Walletobjects;

class AppLinkData extends \Google\Model
{
  protected $androidAppLinkInfoType = AppLinkDataAppLinkInfo::class;
  protected $androidAppLinkInfoDataType = '';
  protected $displayTextType = LocalizedString::class;
  protected $displayTextDataType = '';
  protected $iosAppLinkInfoType = AppLinkDataAppLinkInfo::class;
  protected $iosAppLinkInfoDataType = '';
  protected $webAppLinkInfoType = AppLinkDataAppLinkInfo::class;
  protected $webAppLinkInfoDataType = '';

  
  public function setAndroidAppLinkInfo(AppLinkDataAppLinkInfo $androidAppLinkInfo)
  {
    $this->androidAppLinkInfo = $androidAppLinkInfo;
  }
  
  public function getAndroidAppLinkInfo()
  {
    return $this->androidAppLinkInfo;
  }
  
  public function setDisplayText(LocalizedString $displayText)
  {
    $this->displayText = $displayText;
  }
  
  public function getDisplayText()
  {
    return $this->displayText;
  }
  
  public function setIosAppLinkInfo(AppLinkDataAppLinkInfo $iosAppLinkInfo)
  {
    $this->iosAppLinkInfo = $iosAppLinkInfo;
  }
  
  public function getIosAppLinkInfo()
  {
    return $this->iosAppLinkInfo;
  }
  
  public function setWebAppLinkInfo(AppLinkDataAppLinkInfo $webAppLinkInfo)
  {
    $this->webAppLinkInfo = $webAppLinkInfo;
  }
  
  public function getWebAppLinkInfo()
  {
    return $this->webAppLinkInfo;
  }
}


class_alias(AppLinkData::class, 'Google_Service_Walletobjects_AppLinkData');
