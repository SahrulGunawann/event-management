<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentMessageTableCardCell extends \Google\Model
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


class_alias(GoogleCloudDialogflowV2IntentMessageTableCardCell::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentMessageTableCardCell');
