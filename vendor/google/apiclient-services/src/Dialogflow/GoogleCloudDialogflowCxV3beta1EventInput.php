<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1EventInput extends \Google\Model
{
  
  public $event;

  
  public function setEvent($event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1EventInput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1EventInput');
