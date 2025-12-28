<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3FlowMultiLanguageSettings extends \Google\Collection
{
  protected $collection_key = 'supportedResponseLanguageCodes';
  
  public $enableMultiLanguageDetection;
  
  public $supportedResponseLanguageCodes;

  
  public function setEnableMultiLanguageDetection($enableMultiLanguageDetection)
  {
    $this->enableMultiLanguageDetection = $enableMultiLanguageDetection;
  }
  
  public function getEnableMultiLanguageDetection()
  {
    return $this->enableMultiLanguageDetection;
  }
  
  public function setSupportedResponseLanguageCodes($supportedResponseLanguageCodes)
  {
    $this->supportedResponseLanguageCodes = $supportedResponseLanguageCodes;
  }
  
  public function getSupportedResponseLanguageCodes()
  {
    return $this->supportedResponseLanguageCodes;
  }
}


class_alias(GoogleCloudDialogflowCxV3FlowMultiLanguageSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3FlowMultiLanguageSettings');
