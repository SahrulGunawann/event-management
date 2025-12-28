<?php


namespace Google\Service\CloudIAP;

class ApplicationSettings extends \Google\Model
{
  protected $accessDeniedPageSettingsType = AccessDeniedPageSettings::class;
  protected $accessDeniedPageSettingsDataType = '';
  protected $attributePropagationSettingsType = AttributePropagationSettings::class;
  protected $attributePropagationSettingsDataType = '';
  
  public $cookieDomain;
  protected $csmSettingsType = CsmSettings::class;
  protected $csmSettingsDataType = '';

  
  public function setAccessDeniedPageSettings(AccessDeniedPageSettings $accessDeniedPageSettings)
  {
    $this->accessDeniedPageSettings = $accessDeniedPageSettings;
  }
  
  public function getAccessDeniedPageSettings()
  {
    return $this->accessDeniedPageSettings;
  }
  
  public function setAttributePropagationSettings(AttributePropagationSettings $attributePropagationSettings)
  {
    $this->attributePropagationSettings = $attributePropagationSettings;
  }
  
  public function getAttributePropagationSettings()
  {
    return $this->attributePropagationSettings;
  }
  
  public function setCookieDomain($cookieDomain)
  {
    $this->cookieDomain = $cookieDomain;
  }
  
  public function getCookieDomain()
  {
    return $this->cookieDomain;
  }
  
  public function setCsmSettings(CsmSettings $csmSettings)
  {
    $this->csmSettings = $csmSettings;
  }
  
  public function getCsmSettings()
  {
    return $this->csmSettings;
  }
}


class_alias(ApplicationSettings::class, 'Google_Service_CloudIAP_ApplicationSettings');
