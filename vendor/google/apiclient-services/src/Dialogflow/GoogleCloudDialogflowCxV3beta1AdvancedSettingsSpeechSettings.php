<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1AdvancedSettingsSpeechSettings extends \Google\Model
{
  
  public $endpointerSensitivity;
  
  public $models;
  
  public $noSpeechTimeout;
  
  public $useTimeoutBasedEndpointing;

  
  public function setEndpointerSensitivity($endpointerSensitivity)
  {
    $this->endpointerSensitivity = $endpointerSensitivity;
  }
  
  public function getEndpointerSensitivity()
  {
    return $this->endpointerSensitivity;
  }
  
  public function setModels($models)
  {
    $this->models = $models;
  }
  
  public function getModels()
  {
    return $this->models;
  }
  
  public function setNoSpeechTimeout($noSpeechTimeout)
  {
    $this->noSpeechTimeout = $noSpeechTimeout;
  }
  
  public function getNoSpeechTimeout()
  {
    return $this->noSpeechTimeout;
  }
  
  public function setUseTimeoutBasedEndpointing($useTimeoutBasedEndpointing)
  {
    $this->useTimeoutBasedEndpointing = $useTimeoutBasedEndpointing;
  }
  
  public function getUseTimeoutBasedEndpointing()
  {
    return $this->useTimeoutBasedEndpointing;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1AdvancedSettingsSpeechSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1AdvancedSettingsSpeechSettings');
