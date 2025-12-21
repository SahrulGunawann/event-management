<?php


namespace Google\Service\Forms;

class Form extends \Google\Collection
{
  protected $collection_key = 'items';
  
  public $formId;
  protected $infoType = Info::class;
  protected $infoDataType = '';
  protected $itemsType = Item::class;
  protected $itemsDataType = 'array';
  
  public $linkedSheetId;
  protected $publishSettingsType = PublishSettings::class;
  protected $publishSettingsDataType = '';
  
  public $responderUri;
  
  public $revisionId;
  protected $settingsType = FormSettings::class;
  protected $settingsDataType = '';

  
  public function setFormId($formId)
  {
    $this->formId = $formId;
  }
  
  public function getFormId()
  {
    return $this->formId;
  }
  
  public function setInfo(Info $info)
  {
    $this->info = $info;
  }
  
  public function getInfo()
  {
    return $this->info;
  }
  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setLinkedSheetId($linkedSheetId)
  {
    $this->linkedSheetId = $linkedSheetId;
  }
  
  public function getLinkedSheetId()
  {
    return $this->linkedSheetId;
  }
  
  public function setPublishSettings(PublishSettings $publishSettings)
  {
    $this->publishSettings = $publishSettings;
  }
  
  public function getPublishSettings()
  {
    return $this->publishSettings;
  }
  
  public function setResponderUri($responderUri)
  {
    $this->responderUri = $responderUri;
  }
  
  public function getResponderUri()
  {
    return $this->responderUri;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setSettings(FormSettings $settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
}


class_alias(Form::class, 'Google_Service_Forms_Form');
