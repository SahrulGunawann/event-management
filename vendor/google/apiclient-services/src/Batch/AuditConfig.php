<?php


namespace Google\Service\Batch;

class AuditConfig extends \Google\Collection
{
  protected $collection_key = 'auditLogConfigs';
  protected $auditLogConfigsType = AuditLogConfig::class;
  protected $auditLogConfigsDataType = 'array';
  public $auditLogConfigs;
  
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


class_alias(AuditConfig::class, 'Google_Service_Batch_AuditConfig');
