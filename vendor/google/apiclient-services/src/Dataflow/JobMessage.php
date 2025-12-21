<?php


namespace Google\Service\Dataflow;

class JobMessage extends \Google\Model
{
  
  public const MESSAGE_IMPORTANCE_JOB_MESSAGE_IMPORTANCE_UNKNOWN = 'JOB_MESSAGE_IMPORTANCE_UNKNOWN';
  
  public const MESSAGE_IMPORTANCE_JOB_MESSAGE_DEBUG = 'JOB_MESSAGE_DEBUG';
  
  public const MESSAGE_IMPORTANCE_JOB_MESSAGE_DETAILED = 'JOB_MESSAGE_DETAILED';
  
  public const MESSAGE_IMPORTANCE_JOB_MESSAGE_BASIC = 'JOB_MESSAGE_BASIC';
  
  public const MESSAGE_IMPORTANCE_JOB_MESSAGE_WARNING = 'JOB_MESSAGE_WARNING';
  
  public const MESSAGE_IMPORTANCE_JOB_MESSAGE_ERROR = 'JOB_MESSAGE_ERROR';
  
  public $id;
  
  public $messageImportance;
  
  public $messageText;
  
  public $time;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMessageImportance($messageImportance)
  {
    $this->messageImportance = $messageImportance;
  }
  
  public function getMessageImportance()
  {
    return $this->messageImportance;
  }
  
  public function setMessageText($messageText)
  {
    $this->messageText = $messageText;
  }
  
  public function getMessageText()
  {
    return $this->messageText;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(JobMessage::class, 'Google_Service_Dataflow_JobMessage');
