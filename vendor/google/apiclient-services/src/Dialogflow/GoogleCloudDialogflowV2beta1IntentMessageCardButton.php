<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageCardButton extends \Google\Model
{
  
  public $postback;
  
  public $text;

  
  public function setPostback($postback)
  {
    $this->postback = $postback;
  }
  
  public function getPostback()
  {
    return $this->postback;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageCardButton::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageCardButton');
