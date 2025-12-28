<?php


namespace Google\Service\ServiceControl;

class CheckResponse extends \Google\Model
{
  
  public $dynamicMetadata;
  
  public $headers;
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setDynamicMetadata($dynamicMetadata)
  {
    $this->dynamicMetadata = $dynamicMetadata;
  }
  
  public function getDynamicMetadata()
  {
    return $this->dynamicMetadata;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(CheckResponse::class, 'Google_Service_ServiceControl_CheckResponse');
