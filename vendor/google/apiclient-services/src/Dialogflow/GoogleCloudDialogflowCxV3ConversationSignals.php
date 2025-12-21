<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ConversationSignals extends \Google\Model
{
  protected $turnSignalsType = GoogleCloudDialogflowCxV3TurnSignals::class;
  protected $turnSignalsDataType = '';

  
  public function setTurnSignals(GoogleCloudDialogflowCxV3TurnSignals $turnSignals)
  {
    $this->turnSignals = $turnSignals;
  }
  
  public function getTurnSignals()
  {
    return $this->turnSignals;
  }
}


class_alias(GoogleCloudDialogflowCxV3ConversationSignals::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ConversationSignals');
