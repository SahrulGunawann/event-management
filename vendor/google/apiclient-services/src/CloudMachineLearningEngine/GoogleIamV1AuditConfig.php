<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleIamV1AuditConfig extends \Google\Collection
{
  protected $collection_key = 'auditLogConfigs';
  protected $auditLogConfigsType = GoogleIamV1AuditLogConfig::class;
  protected $auditLogConfigsDataType = 'array';
  
  public $service;

  
  public function setAuditLogConfigs($auditLogConfigs)
  {
    $this->auditLogConfigs = $auditLogConfigs;
  }
  
  public function getAuditLogConfigs()
  {
    return $this->auditLogConfigs;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(GoogleIamV1AuditConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleIamV1AuditConfig');
