<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Probe extends \Google\Model
{
  protected $execType = GoogleCloudAiplatformV1ProbeExecAction::class;
  protected $execDataType = '';
  
  public $failureThreshold;
  protected $grpcType = GoogleCloudAiplatformV1ProbeGrpcAction::class;
  protected $grpcDataType = '';
  protected $httpGetType = GoogleCloudAiplatformV1ProbeHttpGetAction::class;
  protected $httpGetDataType = '';
  
  public $initialDelaySeconds;
  
  public $periodSeconds;
  
  public $successThreshold;
  protected $tcpSocketType = GoogleCloudAiplatformV1ProbeTcpSocketAction::class;
  protected $tcpSocketDataType = '';
  
  public $timeoutSeconds;

  
  public function setExec(GoogleCloudAiplatformV1ProbeExecAction $exec)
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
  
  public function setGrpc(GoogleCloudAiplatformV1ProbeGrpcAction $grpc)
  {
    $this->grpc = $grpc;
  }
  
  public function getGrpc()
  {
    return $this->grpc;
  }
  
  public function setHttpGet(GoogleCloudAiplatformV1ProbeHttpGetAction $httpGet)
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
  
  public function setTcpSocket(GoogleCloudAiplatformV1ProbeTcpSocketAction $tcpSocket)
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


class_alias(GoogleCloudAiplatformV1Probe::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Probe');
