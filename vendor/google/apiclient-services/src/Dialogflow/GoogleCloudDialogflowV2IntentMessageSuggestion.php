<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentMessageSuggestion extends \Google\Model
{
  
  public $title;

  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudDialogflowV2IntentMessageSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentMessageSuggestion');
