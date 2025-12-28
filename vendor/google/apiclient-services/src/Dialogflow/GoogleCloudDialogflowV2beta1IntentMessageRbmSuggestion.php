<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestion extends \Google\Model
{
  protected $actionType = GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedAction::class;
  protected $actionDataType = '';
  protected $replyType = GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedReply::class;
  protected $replyDataType = '';

  
  public function setAction(GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setReply(GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedReply $reply)
  {
    $this->reply = $reply;
  }
  
  public function getReply()
  {
    return $this->reply;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestion');
