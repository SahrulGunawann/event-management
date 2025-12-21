<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2Probe extends \Google\Model
{
  
  public $failureThreshold;
  protected $grpcType = GoogleCloudRunV2GRPCAction::class;
  protected $grpcDataType = '';
  protected $httpGetType = GoogleCloudRunV2HTTPGetAction::class;
  protected $httpGetDataType = '';
  
  public $initialDelaySeconds;
  
  public $periodSeconds;
  protected $tcpSocketType = GoogleCloudRunV2TCPSocketAction::class;
  protected $tcpSocketDataType = '';
  
  public $timeoutSeconds;

  
  public function setFailureThreshold($failureThreshold)
  {
    $this->failureThreshold = $failureThreshold;
  }
  
  public function getFailureThreshold()
  {
    return $this->failureThreshold;
  }
  
  public function setGrpc(GoogleCloudRunV2GRPCAction $grpc)
  {
    $this->grpc = $grpc;
  }
  
  public function getGrpc()
  {
    return $this->grpc;
  }
  
  public function setHttpGet(GoogleCloudRunV2HTTPGetAction $httpGet)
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
  
  public function setTcpSocket(GoogleCloudRunV2TCPSocketAction $tcpSocket)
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


class_alias(GoogleCloudRunV2Probe::class, 'Google_Service_CloudRun_GoogleCloudRunV2Probe');
