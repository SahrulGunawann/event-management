<?php


namespace Google\Service\SQLAdmin;

class SqlServerEntraIdConfig extends \Google\Model
{
  
  public $applicationId;
  
  public $kind;
  
  public $tenantId;

  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(SqlServerEntraIdConfig::class, 'Google_Service_SQLAdmin_SqlServerEntraIdConfig');
