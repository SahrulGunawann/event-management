<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ConversationSignals extends \Google\Model
{
  protected $turnSignalsType = GoogleCloudDialogflowCxV3beta1TurnSignals::class;
  protected $turnSignalsDataType = '';

  
  public function setTurnSignals(GoogleCloudDialogflowCxV3beta1TurnSignals $turnSignals)
  {
    $this->turnSignals = $turnSignals;
  }
  
  public function getTurnSignals()
  {
    return $this->turnSignals;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ConversationSignals::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ConversationSignals');
