<?php


namespace Google\Service\Backupdr;

class DataSourceGcpResource extends \Google\Model
{
  protected $alloyDbClusterDatasourcePropertiesType = AlloyDBClusterDataSourceProperties::class;
  protected $alloyDbClusterDatasourcePropertiesDataType = '';
  protected $cloudSqlInstanceDatasourcePropertiesType = CloudSqlInstanceDataSourceProperties::class;
  protected $cloudSqlInstanceDatasourcePropertiesDataType = '';
  protected $computeInstanceDatasourcePropertiesType = ComputeInstanceDataSourceProperties::class;
  protected $computeInstanceDatasourcePropertiesDataType = '';
  protected $diskDatasourcePropertiesType = DiskDataSourceProperties::class;
  protected $diskDatasourcePropertiesDataType = '';
  
  public $gcpResourcename;
  
  public $location;
  
  public $type;

  
  public function setAlloyDbClusterDatasourceProperties(AlloyDBClusterDataSourceProperties $alloyDbClusterDatasourceProperties)
  {
    $this->alloyDbClusterDatasourceProperties = $alloyDbClusterDatasourceProperties;
  }
  
  public function getAlloyDbClusterDatasourceProperties()
  {
    return $this->alloyDbClusterDatasourceProperties;
  }
  
  public function setCloudSqlInstanceDatasourceProperties(CloudSqlInstanceDataSourceProperties $cloudSqlInstanceDatasourceProperties)
  {
    $this->cloudSqlInstanceDatasourceProperties = $cloudSqlInstanceDatasourceProperties;
  }
  
  public function getCloudSqlInstanceDatasourceProperties()
  {
    return $this->cloudSqlInstanceDatasourceProperties;
  }
  
  public function setComputeInstanceDatasourceProperties(ComputeInstanceDataSourceProperties $computeInstanceDatasourceProperties)
  {
    $this->computeInstanceDatasourceProperties = $computeInstanceDatasourceProperties;
  }
  
  public function getComputeInstanceDatasourceProperties()
  {
    return $this->computeInstanceDatasourceProperties;
  }
  
  public function setDiskDatasourceProperties(DiskDataSourceProperties $diskDatasourceProperties)
  {
    $this->diskDatasourceProperties = $diskDatasourceProperties;
  }
  
  public function getDiskDatasourceProperties()
  {
    return $this->diskDatasourceProperties;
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


class_alias(DataSourceGcpResource::class, 'Google_Service_Backupdr_DataSourceGcpResource');
