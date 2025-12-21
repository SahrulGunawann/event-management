<?php


namespace Google\Service\Dataproc;

class ResizeNodeGroupRequest extends \Google\Model
{
  
  public $gracefulDecommissionTimeout;
  
  public $parentOperationId;
  
  public $requestId;
  
  public $size;

  
  public function setGracefulDecommissionTimeout($gracefulDecommissionTimeout)
  {
    $this->gracefulDecommissionTimeout = $gracefulDecommissionTimeout;
  }
  
  public function getGracefulDecommissionTimeout()
  {
    return $this->gracefulDecommissionTimeout;
  }
  
  public function setParentOperationId($parentOperationId)
  {
    $this->parentOperationId = $parentOperationId;
  }
  
  public function getParentOperationId()
  {
    return $this->parentOperationId;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
}


class_alias(ResizeNodeGroupRequest::class, 'Google_Service_Dataproc_ResizeNodeGroupRequest');
