<?php


namespace Google\Service\Gmail;

class VacationSettings extends \Google\Model
{
  
  public $enableAutoReply;
  
  public $endTime;
  
  public $responseBodyHtml;
  
  public $responseBodyPlainText;
  
  public $responseSubject;
  
  public $restrictToContacts;
  
  public $restrictToDomain;
  
  public $startTime;

  
  public function setEnableAutoReply($enableAutoReply)
  {
    $this->enableAutoReply = $enableAutoReply;
  }
  
  public function getEnableAutoReply()
  {
    return $this->enableAutoReply;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setResponseBodyHtml($responseBodyHtml)
  {
    $this->responseBodyHtml = $responseBodyHtml;
  }
  
  public function getResponseBodyHtml()
  {
    return $this->responseBodyHtml;
  }
  
  public function setResponseBodyPlainText($responseBodyPlainText)
  {
    $this->responseBodyPlainText = $responseBodyPlainText;
  }
  
  public function getResponseBodyPlainText()
  {
    return $this->responseBodyPlainText;
  }
  
  public function setResponseSubject($responseSubject)
  {
    $this->responseSubject = $responseSubject;
  }
  
  public function getResponseSubject()
  {
    return $this->responseSubject;
  }
  
  public function setRestrictToContacts($restrictToContacts)
  {
    $this->restrictToContacts = $restrictToContacts;
  }
  
  public function getRestrictToContacts()
  {
    return $this->restrictToContacts;
  }
  
  public function setRestrictToDomain($restrictToDomain)
  {
    $this->restrictToDomain = $restrictToDomain;
  }
  
  public function getRestrictToDomain()
  {
    return $this->restrictToDomain;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(VacationSettings::class, 'Google_Service_Gmail_VacationSettings');
