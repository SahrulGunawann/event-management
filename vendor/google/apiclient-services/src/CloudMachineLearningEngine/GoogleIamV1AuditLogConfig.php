<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleIamV1AuditLogConfig extends \Google\Collection
{
  
  public const LOG_TYPE_LOG_TYPE_UNSPECIFIED = 'LOG_TYPE_UNSPECIFIED';
  
  public const LOG_TYPE_ADMIN_READ = 'ADMIN_READ';
  
  public const LOG_TYPE_DATA_WRITE = 'DATA_WRITE';
  
  public const LOG_TYPE_DATA_READ = 'DATA_READ';
  protected $collection_key = 'exemptedMembers';
  
  public $exemptedMembers;
  
  public $logType;

  
  public function setExemptedMembers($exemptedMembers)
  {
    $this->exemptedMembers = $exemptedMembers;
  }
  
  public function getExemptedMembers()
  {
    return $this->exemptedMembers;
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


class_alias(GoogleIamV1AuditLogConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleIamV1AuditLogConfig');
