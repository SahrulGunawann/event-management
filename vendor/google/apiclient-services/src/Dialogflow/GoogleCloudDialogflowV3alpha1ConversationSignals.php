<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV3alpha1ConversationSignals extends \Google\Model
{
  protected $turnSignalsType = GoogleCloudDialogflowV3alpha1TurnSignals::class;
  protected $turnSignalsDataType = '';

  
  public function setTurnSignals(GoogleCloudDialogflowV3alpha1TurnSignals $turnSignals)
  {
    $this->turnSignals = $turnSignals;
  }
  
  public function getTurnSignals()
  {
    return $this->turnSignals;
  }
}


class_alias(GoogleCloudDialogflowV3alpha1ConversationSignals::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV3alpha1ConversationSignals');
