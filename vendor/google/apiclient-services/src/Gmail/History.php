<?php


namespace Google\Service\Gmail;

class History extends \Google\Collection
{
  protected $collection_key = 'messagesDeleted';
  
  public $id;
  protected $labelsAddedType = HistoryLabelAdded::class;
  protected $labelsAddedDataType = 'array';
  protected $labelsRemovedType = HistoryLabelRemoved::class;
  protected $labelsRemovedDataType = 'array';
  protected $messagesType = Message::class;
  protected $messagesDataType = 'array';
  protected $messagesAddedType = HistoryMessageAdded::class;
  protected $messagesAddedDataType = 'array';
  protected $messagesDeletedType = HistoryMessageDeleted::class;
  protected $messagesDeletedDataType = 'array';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabelsAdded($labelsAdded)
  {
    $this->labelsAdded = $labelsAdded;
  }
  
  public function getLabelsAdded()
  {
    return $this->labelsAdded;
  }
  
  public function setLabelsRemoved($labelsRemoved)
  {
    $this->labelsRemoved = $labelsRemoved;
  }
  
  public function getLabelsRemoved()
  {
    return $this->labelsRemoved;
  }
  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setMessagesAdded($messagesAdded)
  {
    $this->messagesAdded = $messagesAdded;
  }
  
  public function getMessagesAdded()
  {
    return $this->messagesAdded;
  }
  
  public function setMessagesDeleted($messagesDeleted)
  {
    $this->messagesDeleted = $messagesDeleted;
  }
  
  public function getMessagesDeleted()
  {
    return $this->messagesDeleted;
  }
}


class_alias(History::class, 'Google_Service_Gmail_History');
