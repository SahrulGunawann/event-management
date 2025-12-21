<?php


namespace Google\Service\WorkloadManager;

class Notice extends \Google\Model
{
  
  public $message;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(Notice::class, 'Google_Service_WorkloadManager_Notice');
