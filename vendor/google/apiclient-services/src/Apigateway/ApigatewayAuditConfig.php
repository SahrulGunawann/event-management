<?php


namespace Google\Service\Apigateway;

class ApigatewayAuditConfig extends \Google\Collection
{
  protected $collection_key = 'auditLogConfigs';
  protected $auditLogConfigsType = ApigatewayAuditLogConfig::class;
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


class_alias(ApigatewayAuditConfig::class, 'Google_Service_Apigateway_ApigatewayAuditConfig');
