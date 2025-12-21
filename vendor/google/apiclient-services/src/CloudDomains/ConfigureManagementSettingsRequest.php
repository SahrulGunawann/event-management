<?php


namespace Google\Service\CloudDomains;

class ConfigureManagementSettingsRequest extends \Google\Model
{
  protected $managementSettingsType = ManagementSettings::class;
  protected $managementSettingsDataType = '';
  
  public $updateMask;

  
  public function setManagementSettings(ManagementSettings $managementSettings)
  {
    $this->managementSettings = $managementSettings;
  }
  
  public function getManagementSettings()
  {
    return $this->managementSettings;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(ConfigureManagementSettingsRequest::class, 'Google_Service_CloudDomains_ConfigureManagementSettingsRequest');
