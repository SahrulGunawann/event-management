<?php


namespace Google\Service\Apigateway;

class ApigatewayPolicy extends \Google\Collection
{
  protected $collection_key = 'bindings';
  protected $auditConfigsType = ApigatewayAuditConfig::class;
  protected $auditConfigsDataType = 'array';
  protected $bindingsType = ApigatewayBinding::class;
  protected $bindingsDataType = 'array';
  
  public $etag;
  
  public $version;

  
  public function setAuditConfigs($auditConfigs)
  {
    $this->auditConfigs = $auditConfigs;
  }
  
  public function getAuditConfigs()
  {
    return $this->auditConfigs;
  }
  
  public function setBindings($bindings)
  {
    $this->bindings = $bindings;
  }
  
  public function getBindings()
  {
    return $this->bindings;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ApigatewayPolicy::class, 'Google_Service_Apigateway_ApigatewayPolicy');
