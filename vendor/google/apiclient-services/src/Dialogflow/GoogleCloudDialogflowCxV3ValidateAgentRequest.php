<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ValidateAgentRequest extends \Google\Model
{
  
  public $languageCode;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
}


class_alias(GoogleCloudDialogflowCxV3ValidateAgentRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ValidateAgentRequest');
