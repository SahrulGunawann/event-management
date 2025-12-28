<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ValidateFlowRequest extends \Google\Model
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


class_alias(GoogleCloudDialogflowCxV3ValidateFlowRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ValidateFlowRequest');
