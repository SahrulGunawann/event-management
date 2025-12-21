<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageText extends \Google\Collection
{
  protected $collection_key = 'text';
  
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


class_alias(GoogleCloudDialogflowV2beta1IntentMessageText::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageText');
