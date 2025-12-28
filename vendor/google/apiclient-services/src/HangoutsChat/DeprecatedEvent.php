<?php


namespace Google\Service\HangoutsChat;

class DeprecatedEvent extends \Google\Model
{
  
  public const DIALOG_EVENT_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const DIALOG_EVENT_TYPE_REQUEST_DIALOG = 'REQUEST_DIALOG';
  
  public const DIALOG_EVENT_TYPE_SUBMIT_DIALOG = 'SUBMIT_DIALOG';
  
  public const DIALOG_EVENT_TYPE_CANCEL_DIALOG = 'CANCEL_DIALOG';
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_MESSAGE = 'MESSAGE';
  
  public const TYPE_ADDED_TO_SPACE = 'ADDED_TO_SPACE';
  
  public const TYPE_REMOVED_FROM_SPACE = 'REMOVED_FROM_SPACE';
  
  public const TYPE_CARD_CLICKED = 'CARD_CLICKED';
  
  public const TYPE_WIDGET_UPDATED = 'WIDGET_UPDATED';
  
  public const TYPE_APP_COMMAND = 'APP_COMMAND';
  protected $actionType = FormAction::class;
  protected $actionDataType = '';
  protected $appCommandMetadataType = AppCommandMetadata::class;
  protected $appCommandMetadataDataType = '';
  protected $commonType = CommonEventObject::class;
  protected $commonDataType = '';
  
  public $configCompleteRedirectUrl;
  
  public $dialogEventType;
  
  public $eventTime;
  
  public $isDialogEvent;
  protected $messageType = Message::class;
  protected $messageDataType = '';
  protected $spaceType = Space::class;
  protected $spaceDataType = '';
  protected $threadType = Thread::class;
  protected $threadDataType = '';
  
  public $threadKey;
  
  public $token;
  
  public $type;
  protected $userType = User::class;
  protected $userDataType = '';

  
  public function setAction(FormAction $action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setAppCommandMetadata(AppCommandMetadata $appCommandMetadata)
  {
    $this->appCommandMetadata = $appCommandMetadata;
  }
  
  public function getAppCommandMetadata()
  {
    return $this->appCommandMetadata;
  }
  
  public function setCommon(CommonEventObject $common)
  {
    $this->common = $common;
  }
  
  public function getCommon()
  {
    return $this->common;
  }
  
  public function setConfigCompleteRedirectUrl($configCompleteRedirectUrl)
  {
    $this->configCompleteRedirectUrl = $configCompleteRedirectUrl;
  }
  
  public function getConfigCompleteRedirectUrl()
  {
    return $this->configCompleteRedirectUrl;
  }
  
  public function setDialogEventType($dialogEventType)
  {
    $this->dialogEventType = $dialogEventType;
  }
  
  public function getDialogEventType()
  {
    return $this->dialogEventType;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setIsDialogEvent($isDialogEvent)
  {
    $this->isDialogEvent = $isDialogEvent;
  }
  
  public function getIsDialogEvent()
  {
    return $this->isDialogEvent;
  }
  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setSpace(Space $space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
  
  public function setThread(Thread $thread)
  {
    $this->thread = $thread;
  }
  
  public function getThread()
  {
    return $this->thread;
  }
  
  public function setThreadKey($threadKey)
  {
    $this->threadKey = $threadKey;
  }
  
  public function getThreadKey()
  {
    return $this->threadKey;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUser(User $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(DeprecatedEvent::class, 'Google_Service_HangoutsChat_DeprecatedEvent');
