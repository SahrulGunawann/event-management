<?php


namespace Google\Service\ServerlessVPCAccess;

class OperationMetadataV1Beta1 extends \Google\Model
{
  
  public $createTime;
  
  public $endTime;
  
  public $method;
  
  public $target;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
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


class_alias(OperationMetadataV1Beta1::class, 'Google_Service_ServerlessVPCAccess_OperationMetadataV1Beta1');
