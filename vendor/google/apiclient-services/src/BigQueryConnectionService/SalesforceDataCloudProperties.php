<?php


namespace Google\Service\BigQueryConnectionService;

class SalesforceDataCloudProperties extends \Google\Model
{
  
  public $identity;
  
  public $instanceUri;
  
  public $tenantId;

  
  public function setIdentity($identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
  
  public function setInstanceUri($instanceUri)
  {
    $this->instanceUri = $instanceUri;
  }
  
  public function getInstanceUri()
  {
    return $this->instanceUri;
  }
  
  public function setTenantId($tenantId)
  {
    $this->tenantId = $tenantId;
  }
  
  public function getTenantId()
  {
    return $this->tenantId;
  }
}


class_alias(SalesforceDataCloudProperties::class, 'Google_Service_BigQueryConnectionService_SalesforceDataCloudProperties');
