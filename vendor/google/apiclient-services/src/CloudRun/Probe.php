<?php


namespace Google\Service\CloudRun;

class Probe extends \Google\Model
{
  protected $execType = ExecAction::class;
  protected $execDataType = '';
  
  public $failureThreshold;
  protected $httpGetType = HTTPGetAction::class;
  protected $httpGetDataType = '';
  
  public $initialDelaySeconds;
  
  public $periodSeconds;
  
  public $successThreshold;
  protected $tcpSocketType = TCPSocketAction::class;
  protected $tcpSocketDataType = '';
  
  public $timeoutSeconds;

  
  public function setExec(ExecAction $exec)
  {
    $this->exec = $exec;
  }
  
  public function getExec()
  {
    return $this->exec;
  }
  
  public function setFailureThreshold($failureThreshold)
  {
    $this->failureThreshold = $failureThreshold;
  }
  
  public function getFailureThreshold()
  {
    return $this->failureThreshold;
  }
  
  public function setHttpGet(HTTPGetAction $httpGet)
  {
    $this->httpGet = $httpGet;
  }
  
  public function getHttpGet()
  {
    return $this->httpGet;
  }
  
  public function setInitialDelaySeconds($initialDelaySeconds)
  {
    $this->initialDelaySeconds = $initialDelaySeconds;
  }
  
  public function getInitialDelaySeconds()
  {
    return $this->initialDelaySeconds;
  }
  
  public function setPeriodSeconds($periodSeconds)
  {
    $this->periodSeconds = $periodSeconds;
  }
  
  public function getPeriodSeconds()
  {
    return $this->periodSeconds;
  }
  
  public function setSuccessThreshold($successThreshold)
  {
    $this->successThreshold = $successThreshold;
  }
  
  public function getSuccessThreshold()
  {
    return $this->successThreshold;
  }
  
  public function setTcpSocket(TCPSocketAction $tcpSocket)
  {
    $this->tcpSocket = $tcpSocket;
  }
  
  public function getTcpSocket()
  {
    return $this->tcpSocket;
  }
  
  public function setTimeoutSeconds($timeoutSeconds)
  {
    $this->timeoutSeconds = $timeoutSeconds;
  }
  
  public function getTimeoutSeconds()
  {
    return $this->timeoutSeconds;
  }
}


class_alias(Probe::class, 'Google_Service_CloudRun_Probe');
