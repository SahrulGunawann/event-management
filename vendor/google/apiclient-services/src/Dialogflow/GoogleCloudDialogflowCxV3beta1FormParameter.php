<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1FormParameter extends \Google\Model
{
  protected $advancedSettingsType = GoogleCloudDialogflowCxV3beta1AdvancedSettings::class;
  protected $advancedSettingsDataType = '';
  
  public $defaultValue;
  
  public $displayName;
  
  public $entityType;
  protected $fillBehaviorType = GoogleCloudDialogflowCxV3beta1FormParameterFillBehavior::class;
  protected $fillBehaviorDataType = '';
  
  public $isList;
  
  public $redact;
  
  public $required;

  
  public function setAdvancedSettings(GoogleCloudDialogflowCxV3beta1AdvancedSettings $advancedSettings)
  {
    $this->advancedSettings = $advancedSettings;
  }
  
  public function getAdvancedSettings()
  {
    return $this->advancedSettings;
  }
  
  public function setDefaultValue($defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntityType($entityType)
  {
    $this->entityType = $entityType;
  }
  
  public function getEntityType()
  {
    return $this->entityType;
  }
  
  public function setFillBehavior(GoogleCloudDialogflowCxV3beta1FormParameterFillBehavior $fillBehavior)
  {
    $this->fillBehavior = $fillBehavior;
  }
  
  public function getFillBehavior()
  {
    return $this->fillBehavior;
  }
  
  public function setIsList($isList)
  {
    $this->isList = $isList;
  }
  
  public function getIsList()
  {
    return $this->isList;
  }
  
  public function setRedact($redact)
  {
    $this->redact = $redact;
  }
  
  public function getRedact()
  {
    return $this->redact;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1FormParameter::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1FormParameter');
