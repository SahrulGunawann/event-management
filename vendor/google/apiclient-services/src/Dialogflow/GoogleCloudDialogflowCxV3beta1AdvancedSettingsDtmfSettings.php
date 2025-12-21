<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1AdvancedSettingsDtmfSettings extends \Google\Model
{
  
  public $enabled;
  
  public $endpointingTimeoutDuration;
  
  public $finishDigit;
  
  public $interdigitTimeoutDuration;
  
  public $maxDigits;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setEndpointingTimeoutDuration($endpointingTimeoutDuration)
  {
    $this->endpointingTimeoutDuration = $endpointingTimeoutDuration;
  }
  
  public function getEndpointingTimeoutDuration()
  {
    return $this->endpointingTimeoutDuration;
  }
  
  public function setFinishDigit($finishDigit)
  {
    $this->finishDigit = $finishDigit;
  }
  
  public function getFinishDigit()
  {
    return $this->finishDigit;
  }
  
  public function setInterdigitTimeoutDuration($interdigitTimeoutDuration)
  {
    $this->interdigitTimeoutDuration = $interdigitTimeoutDuration;
  }
  
  public function getInterdigitTimeoutDuration()
  {
    return $this->interdigitTimeoutDuration;
  }
  
  public function setMaxDigits($maxDigits)
  {
    $this->maxDigits = $maxDigits;
  }
  
  public function getMaxDigits()
  {
    return $this->maxDigits;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1AdvancedSettingsDtmfSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1AdvancedSettingsDtmfSettings');
