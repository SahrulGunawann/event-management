<?php


namespace Google\Service\MigrationCenterAPI;

class SqlServerDatabaseDeployment extends \Google\Collection
{
  protected $collection_key = 'traceFlags';
  protected $featuresType = SqlServerFeature::class;
  protected $featuresDataType = 'array';
  protected $serverFlagsType = SqlServerServerFlag::class;
  protected $serverFlagsDataType = 'array';
  protected $traceFlagsType = SqlServerTraceFlag::class;
  protected $traceFlagsDataType = 'array';

  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setServerFlags($serverFlags)
  {
    $this->serverFlags = $serverFlags;
  }
  
  public function getServerFlags()
  {
    return $this->serverFlags;
  }
  
  public function setTraceFlags($traceFlags)
  {
    $this->traceFlags = $traceFlags;
  }
  
  public function getTraceFlags()
  {
    return $this->traceFlags;
  }
}


class_alias(SqlServerDatabaseDeployment::class, 'Google_Service_MigrationCenterAPI_SqlServerDatabaseDeployment');
