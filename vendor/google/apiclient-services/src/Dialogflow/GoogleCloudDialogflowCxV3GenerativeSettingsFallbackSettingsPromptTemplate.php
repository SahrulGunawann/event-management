<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3GenerativeSettingsFallbackSettingsPromptTemplate extends \Google\Model
{
  
  public $displayName;
  
  public $frozen;
  
  public $promptText;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFrozen($frozen)
  {
    $this->frozen = $frozen;
  }
  
  public function getFrozen()
  {
    return $this->frozen;
  }
  
  public function setPromptText($promptText)
  {
    $this->promptText = $promptText;
  }
  
  public function getPromptText()
  {
    return $this->promptText;
  }
}


class_alias(GoogleCloudDialogflowCxV3GenerativeSettingsFallbackSettingsPromptTemplate::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3GenerativeSettingsFallbackSettingsPromptTemplate');
