<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1AdvancedSettingsLoggingSettings extends \Google\Model
{
  
  public $enableConsentBasedRedaction;
  
  public $enableInteractionLogging;
  
  public $enableStackdriverLogging;

  
  public function setEnableConsentBasedRedaction($enableConsentBasedRedaction)
  {
    $this->enableConsentBasedRedaction = $enableConsentBasedRedaction;
  }
  
  public function getEnableConsentBasedRedaction()
  {
    return $this->enableConsentBasedRedaction;
  }
  
  public function setEnableInteractionLogging($enableInteractionLogging)
  {
    $this->enableInteractionLogging = $enableInteractionLogging;
  }
  
  public function getEnableInteractionLogging()
  {
    return $this->enableInteractionLogging;
  }
  
  public function setEnableStackdriverLogging($enableStackdriverLogging)
  {
    $this->enableStackdriverLogging = $enableStackdriverLogging;
  }
  
  public function getEnableStackdriverLogging()
  {
    return $this->enableStackdriverLogging;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1AdvancedSettingsLoggingSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1AdvancedSettingsLoggingSettings');
