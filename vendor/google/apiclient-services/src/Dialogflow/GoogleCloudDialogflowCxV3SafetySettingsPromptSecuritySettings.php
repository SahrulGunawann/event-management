<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SafetySettingsPromptSecuritySettings extends \Google\Model
{
  
  public $enablePromptSecurity;

  
  public function setEnablePromptSecurity($enablePromptSecurity)
  {
    $this->enablePromptSecurity = $enablePromptSecurity;
  }
  
  public function getEnablePromptSecurity()
  {
    return $this->enablePromptSecurity;
  }
}


class_alias(GoogleCloudDialogflowCxV3SafetySettingsPromptSecuritySettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SafetySettingsPromptSecuritySettings');
