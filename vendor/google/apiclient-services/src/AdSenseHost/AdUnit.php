<?php


namespace Google\Service\AdSenseHost;

class AdUnit extends \Google\Model
{
  
  public $code;
  protected $contentAdsSettingsType = AdUnitContentAdsSettings::class;
  protected $contentAdsSettingsDataType = '';
  protected $customStyleType = AdStyle::class;
  protected $customStyleDataType = '';
  
  public $id;
  
  public $kind;
  protected $mobileContentAdsSettingsType = AdUnitMobileContentAdsSettings::class;
  protected $mobileContentAdsSettingsDataType = '';
  
  public $name;
  
  public $status;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setContentAdsSettings(AdUnitContentAdsSettings $contentAdsSettings)
  {
    $this->contentAdsSettings = $contentAdsSettings;
  }
  
  public function getContentAdsSettings()
  {
    return $this->contentAdsSettings;
  }
  
  public function setCustomStyle(AdStyle $customStyle)
  {
    $this->customStyle = $customStyle;
  }
  
  public function getCustomStyle()
  {
    return $this->customStyle;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMobileContentAdsSettings(AdUnitMobileContentAdsSettings $mobileContentAdsSettings)
  {
    $this->mobileContentAdsSettings = $mobileContentAdsSettings;
  }
  
  public function getMobileContentAdsSettings()
  {
    return $this->mobileContentAdsSettings;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(AdUnit::class, 'Google_Service_AdSenseHost_AdUnit');
