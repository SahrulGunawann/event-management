<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1ViolationExceptionContext extends \Google\Model
{
  
  public $acknowledgementTime;
  
  public $comment;
  
  public $userName;

  
  public function setAcknowledgementTime($acknowledgementTime)
  {
    $this->acknowledgementTime = $acknowledgementTime;
  }
  
  public function getAcknowledgementTime()
  {
    return $this->acknowledgementTime;
  }
  
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  
  public function getComment()
  {
    return $this->comment;
  }
  
  public function setUserName($userName)
  {
    $this->userName = $userName;
  }
  
  public function getUserName()
  {
    return $this->userName;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1ViolationExceptionContext::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1ViolationExceptionContext');
