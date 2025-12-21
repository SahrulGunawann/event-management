<?php


namespace Google\Service\ServiceControl;

class Response extends \Google\Model
{
  
  public $backendLatency;
  
  public $code;
  
  public $headers;
  
  public $size;
  
  public $time;

  
  public function setBackendLatency($backendLatency)
  {
    $this->backendLatency = $backendLatency;
  }
  
  public function getBackendLatency()
  {
    return $this->backendLatency;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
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


class_alias(Response::class, 'Google_Service_ServiceControl_Response');
