<?php


namespace Google\Service\Gmail;

class Thread extends \Google\Collection
{
  protected $collection_key = 'messages';
  
  public $historyId;
  
  public $id;
  protected $messagesType = Message::class;
  protected $messagesDataType = 'array';
  
  public $snippet;

  
  public function setHistoryId($historyId)
  {
    $this->historyId = $historyId;
  }
  
  public function getHistoryId()
  {
    return $this->historyId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMessages($messages)
  {
    $this->messages = $messages;
  }
  
  public function getMessages()
  {
    return $this->messages;
  }
  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(Thread::class, 'Google_Service_Gmail_Thread');
