<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2IntentMessageBasicCardButton extends \Google\Model
{
  protected $openUriActionType = GoogleCloudDialogflowV2IntentMessageBasicCardButtonOpenUriAction::class;
  protected $openUriActionDataType = '';
  
  public $title;

  
  public function setOpenUriAction(GoogleCloudDialogflowV2IntentMessageBasicCardButtonOpenUriAction $openUriAction)
  {
    $this->openUriAction = $openUriAction;
  }
  
  public function getOpenUriAction()
  {
    return $this->openUriAction;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudDialogflowV2IntentMessageBasicCardButton::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2IntentMessageBasicCardButton');
