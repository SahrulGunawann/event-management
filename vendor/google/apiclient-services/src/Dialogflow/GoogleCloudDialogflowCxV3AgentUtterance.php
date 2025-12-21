<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3AgentUtterance extends \Google\Model
{
  
  public $text;

  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowCxV3AgentUtterance::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3AgentUtterance');
