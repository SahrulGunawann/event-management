<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageTableCardCell extends \Google\Model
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


class_alias(GoogleCloudDialogflowV2beta1IntentMessageTableCardCell::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageTableCardCell');
