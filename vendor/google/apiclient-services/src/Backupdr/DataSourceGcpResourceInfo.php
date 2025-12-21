<?php


namespace Google\Service\Backupdr;

class DataSourceGcpResourceInfo extends \Google\Model
{
  protected $cloudSqlInstancePropertiesType = CloudSqlInstanceDataSourceReferenceProperties::class;
  protected $cloudSqlInstancePropertiesDataType = '';
  
  public $gcpResourcename;
  
  public $location;
  
  public $type;

  
  public function setCloudSqlInstanceProperties(CloudSqlInstanceDataSourceReferenceProperties $cloudSqlInstanceProperties)
  {
    $this->cloudSqlInstanceProperties = $cloudSqlInstanceProperties;
  }
  
  public function getCloudSqlInstanceProperties()
  {
    return $this->cloudSqlInstanceProperties;
  }
  
  public function setGcpResourcename($gcpResourcename)
  {
    $this->gcpResourcename = $gcpResourcename;
  }
  
  public function getGcpResourcename()
  {
    return $this->gcpResourcename;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(DataSourceGcpResourceInfo::class, 'Google_Service_Backupdr_DataSourceGcpResourceInfo');
