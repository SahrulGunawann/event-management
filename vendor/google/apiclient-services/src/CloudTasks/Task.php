<?php


namespace Google\Service\CloudTasks;

class Task extends \Google\Model
{
  
  public const VIEW_VIEW_UNSPECIFIED = 'VIEW_UNSPECIFIED';
  
  public const VIEW_BASIC = 'BASIC';
  
  public const VIEW_FULL = 'FULL';
  protected $appEngineHttpRequestType = AppEngineHttpRequest::class;
  protected $appEngineHttpRequestDataType = '';
  
  public $createTime;
  
  public $dispatchCount;
  
  public $dispatchDeadline;
  protected $firstAttemptType = Attempt::class;
  protected $firstAttemptDataType = '';
  protected $httpRequestType = HttpRequest::class;
  protected $httpRequestDataType = '';
  protected $lastAttemptType = Attempt::class;
  protected $lastAttemptDataType = '';
  
  public $name;
  
  public $responseCount;
  
  public $scheduleTime;
  
  public $view;

  
  public function setAppEngineHttpRequest(AppEngineHttpRequest $appEngineHttpRequest)
  {
    $this->appEngineHttpRequest = $appEngineHttpRequest;
  }
  
  public function getAppEngineHttpRequest()
  {
    return $this->appEngineHttpRequest;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDispatchCount($dispatchCount)
  {
    $this->dispatchCount = $dispatchCount;
  }
  
  public function getDispatchCount()
  {
    return $this->dispatchCount;
  }
  
  public function setDispatchDeadline($dispatchDeadline)
  {
    $this->dispatchDeadline = $dispatchDeadline;
  }
  
  public function getDispatchDeadline()
  {
    return $this->dispatchDeadline;
  }
  
  public function setFirstAttempt(Attempt $firstAttempt)
  {
    $this->firstAttempt = $firstAttempt;
  }
  
  public function getFirstAttempt()
  {
    return $this->firstAttempt;
  }
  
  public function setHttpRequest(HttpRequest $httpRequest)
  {
    $this->httpRequest = $httpRequest;
  }
  
  public function getHttpRequest()
  {
    return $this->httpRequest;
  }
  
  public function setLastAttempt(Attempt $lastAttempt)
  {
    $this->lastAttempt = $lastAttempt;
  }
  
  public function getLastAttempt()
  {
    return $this->lastAttempt;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResponseCount($responseCount)
  {
    $this->responseCount = $responseCount;
  }
  
  public function getResponseCount()
  {
    return $this->responseCount;
  }
  
  public function setScheduleTime($scheduleTime)
  {
    $this->scheduleTime = $scheduleTime;
  }
  
  public function getScheduleTime()
  {
    return $this->scheduleTime;
  }
  
  public function setView($view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(Task::class, 'Google_Service_CloudTasks_Task');
