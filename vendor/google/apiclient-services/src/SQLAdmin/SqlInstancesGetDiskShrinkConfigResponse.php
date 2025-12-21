<?php


namespace Google\Service\SQLAdmin;

class SqlInstancesGetDiskShrinkConfigResponse extends \Google\Model
{
  
  public $kind;
  
  public $message;
  
  public $minimalTargetSizeGb;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setMinimalTargetSizeGb($minimalTargetSizeGb)
  {
    $this->minimalTargetSizeGb = $minimalTargetSizeGb;
  }
  
  public function getMinimalTargetSizeGb()
  {
    return $this->minimalTargetSizeGb;
  }
}


class_alias(SqlInstancesGetDiskShrinkConfigResponse::class, 'Google_Service_SQLAdmin_SqlInstancesGetDiskShrinkConfigResponse');
