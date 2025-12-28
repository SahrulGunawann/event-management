<?php


namespace Google\Service\OracleDatabase;

class CloudExadataInfrastructure extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  
  public $entitlementId;
  
  public $gcpOracleZone;
  
  public $labels;
  
  public $name;
  protected $propertiesType = CloudExadataInfrastructureProperties::class;
  protected $propertiesDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntitlementId($entitlementId)
  {
    $this->entitlementId = $entitlementId;
  }
  
  public function getEntitlementId()
  {
    return $this->entitlementId;
  }
  
  public function setGcpOracleZone($gcpOracleZone)
  {
    $this->gcpOracleZone = $gcpOracleZone;
  }
  
  public function getGcpOracleZone()
  {
    return $this->gcpOracleZone;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties(CloudExadataInfrastructureProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(CloudExadataInfrastructure::class, 'Google_Service_OracleDatabase_CloudExadataInfrastructure');
