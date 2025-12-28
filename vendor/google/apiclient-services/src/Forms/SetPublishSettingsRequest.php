<?php


namespace Google\Service\Forms;

class SetPublishSettingsRequest extends \Google\Model
{
  protected $publishSettingsType = PublishSettings::class;
  protected $publishSettingsDataType = '';
  
  public $updateMask;

  
  public function setPublishSettings(PublishSettings $publishSettings)
  {
    $this->publishSettings = $publishSettings;
  }
  
  public function getPublishSettings()
  {
    return $this->publishSettings;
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


class_alias(SetPublishSettingsRequest::class, 'Google_Service_Forms_SetPublishSettingsRequest');
