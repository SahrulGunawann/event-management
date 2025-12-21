<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InspectJobConfig extends \Google\Collection
{
  protected $collection_key = 'actions';
  protected $actionsType = GooglePrivacyDlpV2Action::class;
  protected $actionsDataType = 'array';
  protected $inspectConfigType = GooglePrivacyDlpV2InspectConfig::class;
  protected $inspectConfigDataType = '';
  
  public $inspectTemplateName;
  protected $storageConfigType = GooglePrivacyDlpV2StorageConfig::class;
  protected $storageConfigDataType = '';

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setInspectConfig(GooglePrivacyDlpV2InspectConfig $inspectConfig)
  {
    $this->inspectConfig = $inspectConfig;
  }
  
  public function getInspectConfig()
  {
    return $this->inspectConfig;
  }
  
  public function setInspectTemplateName($inspectTemplateName)
  {
    $this->inspectTemplateName = $inspectTemplateName;
  }
  
  public function getInspectTemplateName()
  {
    return $this->inspectTemplateName;
  }
  
  public function setStorageConfig(GooglePrivacyDlpV2StorageConfig $storageConfig)
  {
    $this->storageConfig = $storageConfig;
  }
  
  public function getStorageConfig()
  {
    return $this->storageConfig;
  }
}


class_alias(GooglePrivacyDlpV2InspectJobConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2InspectJobConfig');
