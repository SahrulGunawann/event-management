<?php


namespace Google\Service\SQLAdmin;

class TruncateLogContext extends \Google\Model
{
  
  public $kind;
  
  public $logType;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLogType($logType)
  {
    $this->logType = $logType;
  }
  
  public function getLogType()
  {
    return $this->logType;
  }
}


class_alias(TruncateLogContext::class, 'Google_Service_SQLAdmin_TruncateLogContext');
