<?php


namespace Google\Service\Gmail;

class Label extends \Google\Model
{
  
  public const LABEL_LIST_VISIBILITY_labelShow = 'labelShow';
  
  public const LABEL_LIST_VISIBILITY_labelShowIfUnread = 'labelShowIfUnread';
  
  public const LABEL_LIST_VISIBILITY_labelHide = 'labelHide';
  
  public const MESSAGE_LIST_VISIBILITY_show = 'show';
  
  public const MESSAGE_LIST_VISIBILITY_hide = 'hide';
  
  public const TYPE_system = 'system';
  
  public const TYPE_user = 'user';
  protected $colorType = LabelColor::class;
  protected $colorDataType = '';
  
  public $id;
  
  public $labelListVisibility;
  
  public $messageListVisibility;
  
  public $messagesTotal;
  
  public $messagesUnread;
  
  public $name;
  
  public $threadsTotal;
  
  public $threadsUnread;
  
  public $type;

  
  public function setColor(LabelColor $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabelListVisibility($labelListVisibility)
  {
    $this->labelListVisibility = $labelListVisibility;
  }
  
  public function getLabelListVisibility()
  {
    return $this->labelListVisibility;
  }
  
  public function setMessageListVisibility($messageListVisibility)
  {
    $this->messageListVisibility = $messageListVisibility;
  }
  
  public function getMessageListVisibility()
  {
    return $this->messageListVisibility;
  }
  
  public function setMessagesTotal($messagesTotal)
  {
    $this->messagesTotal = $messagesTotal;
  }
  
  public function getMessagesTotal()
  {
    return $this->messagesTotal;
  }
  
  public function setMessagesUnread($messagesUnread)
  {
    $this->messagesUnread = $messagesUnread;
  }
  
  public function getMessagesUnread()
  {
    return $this->messagesUnread;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setThreadsTotal($threadsTotal)
  {
    $this->threadsTotal = $threadsTotal;
  }
  
  public function getThreadsTotal()
  {
    return $this->threadsTotal;
  }
  
  public function setThreadsUnread($threadsUnread)
  {
    $this->threadsUnread = $threadsUnread;
  }
  
  public function getThreadsUnread()
  {
    return $this->threadsUnread;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Label::class, 'Google_Service_Gmail_Label');
