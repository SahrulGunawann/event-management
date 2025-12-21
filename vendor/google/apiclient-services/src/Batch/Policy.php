<?php


namespace Google\Service\Batch;

class Policy extends \Google\Collection
{
  protected $collection_key = 'bindings';
  protected $auditConfigsType = AuditConfig::class;
  protected $auditConfigsDataType = 'array';
  public $auditConfigs;
  protected $bindingsType = Binding::class;
  protected $bindingsDataType = 'array';
  public $bindings;
  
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


class_alias(Policy::class, 'Google_Service_Batch_Policy');
