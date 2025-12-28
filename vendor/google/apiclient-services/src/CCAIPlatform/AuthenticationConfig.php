<?php


namespace Google\Service\CCAIPlatform;

class AuthenticationConfig extends \Google\Model
{
  protected $basicAuthSettingType = BasicAuthConfig::class;
  protected $basicAuthSettingDataType = '';
  
  public $name;
  protected $samlSettingType = SamlConfig::class;
  protected $samlSettingDataType = '';

  
  public function setBasicAuthSetting(BasicAuthConfig $basicAuthSetting)
  {
    $this->basicAuthSetting = $basicAuthSetting;
  }
  
  public function getBasicAuthSetting()
  {
    return $this->basicAuthSetting;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSamlSetting(SamlConfig $samlSetting)
  {
    $this->samlSetting = $samlSetting;
  }
  
  public function getSamlSetting()
  {
    return $this->samlSetting;
  }
}


class_alias(AuthenticationConfig::class, 'Google_Service_CCAIPlatform_AuthenticationConfig');
