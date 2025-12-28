<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedReply extends \Google\Model
{
  
  public $postbackData;
  
  public $text;

  
  public function setPostbackData($postbackData)
  {
    $this->postbackData = $postbackData;
  }
  
  public function getPostbackData()
  {
    return $this->postbackData;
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


class_alias(GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedReply::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedReply');
