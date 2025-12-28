<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3RunTestCaseRequest extends \Google\Model
{
  
  public $environment;

  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
}


class_alias(GoogleCloudDialogflowCxV3RunTestCaseRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3RunTestCaseRequest');
