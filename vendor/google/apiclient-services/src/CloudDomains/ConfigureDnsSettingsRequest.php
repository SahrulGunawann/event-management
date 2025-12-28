<?php


namespace Google\Service\CloudDomains;

class ConfigureDnsSettingsRequest extends \Google\Model
{
  protected $dnsSettingsType = DnsSettings::class;
  protected $dnsSettingsDataType = '';
  
  public $updateMask;
  
  public $validateOnly;

  
  public function setDnsSettings(DnsSettings $dnsSettings)
  {
    $this->dnsSettings = $dnsSettings;
  }
  
  public function getDnsSettings()
  {
    return $this->dnsSettings;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(ConfigureDnsSettingsRequest::class, 'Google_Service_CloudDomains_ConfigureDnsSettingsRequest');
