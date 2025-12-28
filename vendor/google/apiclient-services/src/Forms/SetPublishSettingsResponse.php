<?php


namespace Google\Service\Forms;

class SetPublishSettingsResponse extends \Google\Model
{
  
  public $formId;
  protected $publishSettingsType = PublishSettings::class;
  protected $publishSettingsDataType = '';

  
  public function setFormId($formId)
  {
    $this->formId = $formId;
  }
  
  public function getFormId()
  {
    return $this->formId;
  }
  
  public function setPublishSettings(PublishSettings $publishSettings)
  {
    $this->publishSettings = $publishSettings;
  }
  
  public function getPublishSettings()
  {
    return $this->publishSettings;
  }
}


class_alias(SetPublishSettingsResponse::class, 'Google_Service_Forms_SetPublishSettingsResponse');
