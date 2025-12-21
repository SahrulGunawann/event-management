<?php


namespace Google\Service\ServerlessVPCAccess;

class OperationMetadataV1Alpha1 extends \Google\Model
{
  
  public $endTime;
  
  public $insertTime;
  
  public $method;
  
  public $target;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setInsertTime($insertTime)
  {
    $this->insertTime = $insertTime;
  }
  
  public function getInsertTime()
  {
    return $this->insertTime;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(OperationMetadataV1Alpha1::class, 'Google_Service_ServerlessVPCAccess_OperationMetadataV1Alpha1');
