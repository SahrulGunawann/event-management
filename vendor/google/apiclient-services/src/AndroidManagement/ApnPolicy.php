<?php


namespace Google\Service\AndroidManagement;

class ApnPolicy extends \Google\Collection
{
  
  public const OVERRIDE_APNS_OVERRIDE_APNS_UNSPECIFIED = 'OVERRIDE_APNS_UNSPECIFIED';
  
  public const OVERRIDE_APNS_OVERRIDE_APNS_DISABLED = 'OVERRIDE_APNS_DISABLED';
  
  public const OVERRIDE_APNS_OVERRIDE_APNS_ENABLED = 'OVERRIDE_APNS_ENABLED';
  protected $collection_key = 'apnSettings';
  protected $apnSettingsType = ApnSetting::class;
  protected $apnSettingsDataType = 'array';
  
  public $overrideApns;

  
  public function setApnSettings($apnSettings)
  {
    $this->apnSettings = $apnSettings;
  }
  
  public function getApnSettings()
  {
    return $this->apnSettings;
  }
  
  public function setOverrideApns($overrideApns)
  {
    $this->overrideApns = $overrideApns;
  }
  
  public function getOverrideApns()
  {
    return $this->overrideApns;
  }
}


class_alias(ApnPolicy::class, 'Google_Service_AndroidManagement_ApnPolicy');
