<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SessionInfo extends \Google\Model
{
  
  public $parameters;
  
  public $session;

  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setSession($session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
}


class_alias(GoogleCloudDialogflowCxV3SessionInfo::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SessionInfo');
