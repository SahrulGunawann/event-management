<?php


namespace Google\Service\Gmail;

class Profile extends \Google\Model
{
  
  public $emailAddress;
  
  public $historyId;
  
  public $messagesTotal;
  
  public $threadsTotal;

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setHistoryId($historyId)
  {
    $this->historyId = $historyId;
  }
  
  public function getHistoryId()
  {
    return $this->historyId;
  }
  
  public function setMessagesTotal($messagesTotal)
  {
    $this->messagesTotal = $messagesTotal;
  }
  
  public function getMessagesTotal()
  {
    return $this->messagesTotal;
  }
  
  public function setThreadsTotal($threadsTotal)
  {
    $this->threadsTotal = $threadsTotal;
  }
  
  public function getThreadsTotal()
  {
    return $this->threadsTotal;
  }
}


class_alias(Profile::class, 'Google_Service_Gmail_Profile');
