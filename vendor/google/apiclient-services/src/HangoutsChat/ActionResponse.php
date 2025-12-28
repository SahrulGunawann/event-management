<?php


namespace Google\Service\HangoutsChat;

class ActionResponse extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_NEW_MESSAGE = 'NEW_MESSAGE';
  
  public const TYPE_UPDATE_MESSAGE = 'UPDATE_MESSAGE';
  
  public const TYPE_UPDATE_USER_MESSAGE_CARDS = 'UPDATE_USER_MESSAGE_CARDS';
  
  public const TYPE_REQUEST_CONFIG = 'REQUEST_CONFIG';
  
  public const TYPE_DIALOG = 'DIALOG';
  
  public const TYPE_UPDATE_WIDGET = 'UPDATE_WIDGET';
  protected $dialogActionType = DialogAction::class;
  protected $dialogActionDataType = '';
  
  public $type;
  protected $updatedWidgetType = UpdatedWidget::class;
  protected $updatedWidgetDataType = '';
  
  public $url;

  
  public function setDialogAction(DialogAction $dialogAction)
  {
    $this->dialogAction = $dialogAction;
  }
  
  public function getDialogAction()
  {
    return $this->dialogAction;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdatedWidget(UpdatedWidget $updatedWidget)
  {
    $this->updatedWidget = $updatedWidget;
  }
  
  public function getUpdatedWidget()
  {
    return $this->updatedWidget;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(ActionResponse::class, 'Google_Service_HangoutsChat_ActionResponse');
