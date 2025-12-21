<?php


namespace Google\Service\Dfareporting;

class SiteVideoSettings extends \Google\Model
{
  public const ORIENTATION_ANY = 'ANY';
  public const ORIENTATION_LANDSCAPE = 'LANDSCAPE';
  public const ORIENTATION_PORTRAIT = 'PORTRAIT';
  protected $companionSettingsType = SiteCompanionSetting::class;
  protected $companionSettingsDataType = '';
  
  public $kind;
  
  public $obaEnabled;
  protected $obaSettingsType = ObaIcon::class;
  protected $obaSettingsDataType = '';
  
  public $orientation;
  
  public $publisherSpecificationId;
  protected $skippableSettingsType = SiteSkippableSetting::class;
  protected $skippableSettingsDataType = '';
  protected $transcodeSettingsType = SiteTranscodeSetting::class;
  protected $transcodeSettingsDataType = '';

  
  public function setCompanionSettings(SiteCompanionSetting $companionSettings)
  {
    $this->companionSettings = $companionSettings;
  }
  
  public function getCompanionSettings()
  {
    return $this->companionSettings;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setObaEnabled($obaEnabled)
  {
    $this->obaEnabled = $obaEnabled;
  }
  
  public function getObaEnabled()
  {
    return $this->obaEnabled;
  }
  
  public function setObaSettings(ObaIcon $obaSettings)
  {
    $this->obaSettings = $obaSettings;
  }
  
  public function getObaSettings()
  {
    return $this->obaSettings;
  }
  
  public function setOrientation($orientation)
  {
    $this->orientation = $orientation;
  }
  
  public function getOrientation()
  {
    return $this->orientation;
  }
  
  public function setPublisherSpecificationId($publisherSpecificationId)
  {
    $this->publisherSpecificationId = $publisherSpecificationId;
  }
  
  public function getPublisherSpecificationId()
  {
    return $this->publisherSpecificationId;
  }
  
  public function setSkippableSettings(SiteSkippableSetting $skippableSettings)
  {
    $this->skippableSettings = $skippableSettings;
  }
  
  public function getSkippableSettings()
  {
    return $this->skippableSettings;
  }
  
  public function setTranscodeSettings(SiteTranscodeSetting $transcodeSettings)
  {
    $this->transcodeSettings = $transcodeSettings;
  }
  
  public function getTranscodeSettings()
  {
    return $this->transcodeSettings;
  }
}


class_alias(SiteVideoSettings::class, 'Google_Service_Dfareporting_SiteVideoSettings');
