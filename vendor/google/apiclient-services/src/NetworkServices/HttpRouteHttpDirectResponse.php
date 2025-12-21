<?php


namespace Google\Service\NetworkServices;

class HttpRouteHttpDirectResponse extends \Google\Model
{
  
  public $bytesBody;
  
  public $status;
  
  public $stringBody;

  
  public function setBytesBody($bytesBody)
  {
    $this->bytesBody = $bytesBody;
  }
  
  public function getBytesBody()
  {
    return $this->bytesBody;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setStringBody($stringBody)
  {
    $this->stringBody = $stringBody;
  }
  
  public function getStringBody()
  {
    return $this->stringBody;
  }
}


class_alias(HttpRouteHttpDirectResponse::class, 'Google_Service_NetworkServices_HttpRouteHttpDirectResponse');
