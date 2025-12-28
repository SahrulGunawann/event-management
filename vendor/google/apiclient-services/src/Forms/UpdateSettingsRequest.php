<?php


namespace Google\Service\Forms;

class UpdateSettingsRequest extends \Google\Model
{
  protected $settingsType = FormSettings::class;
  protected $settingsDataType = '';
  
  public $updateMask;

  
  public function setSettings(FormSettings $settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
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


class_alias(UpdateSettingsRequest::class, 'Google_Service_Forms_UpdateSettingsRequest');
