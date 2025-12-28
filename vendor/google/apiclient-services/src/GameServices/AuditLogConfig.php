<?php


namespace Google\Service\GameServices;

class AuditLogConfig extends \Google\Collection
{
  protected $collection_key = 'exemptedMembers';
  
  public $exemptedMembers;
  
  public $ignoreChildExemptions;
  
  public $logType;

  
  public function setExemptedMembers($exemptedMembers)
  {
    $this->exemptedMembers = $exemptedMembers;
  }
  
  public function getExemptedMembers()
  {
    return $this->exemptedMembers;
  }
  
  public function setIgnoreChildExemptions($ignoreChildExemptions)
  {
    $this->ignoreChildExemptions = $ignoreChildExemptions;
  }
  
  public function getIgnoreChildExemptions()
  {
    return $this->ignoreChildExemptions;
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


class_alias(AuditLogConfig::class, 'Google_Service_GameServices_AuditLogConfig');
