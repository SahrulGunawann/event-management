<?php


namespace Google\Service\MigrationCenterAPI;

class AssetFrame extends \Google\Collection
{
  
  public const COLLECTION_TYPE_SOURCE_TYPE_UNKNOWN = 'SOURCE_TYPE_UNKNOWN';
  
  public const COLLECTION_TYPE_SOURCE_TYPE_UPLOAD = 'SOURCE_TYPE_UPLOAD';
  
  public const COLLECTION_TYPE_SOURCE_TYPE_GUEST_OS_SCAN = 'SOURCE_TYPE_GUEST_OS_SCAN';
  
  public const COLLECTION_TYPE_SOURCE_TYPE_INVENTORY_SCAN = 'SOURCE_TYPE_INVENTORY_SCAN';
  
  public const COLLECTION_TYPE_SOURCE_TYPE_CUSTOM = 'SOURCE_TYPE_CUSTOM';
  
  public const COLLECTION_TYPE_SOURCE_TYPE_DISCOVERY_CLIENT = 'SOURCE_TYPE_DISCOVERY_CLIENT';
  protected $collection_key = 'performanceSamples';
  
  public $attributes;
  
  public $collectionType;
  protected $databaseDeploymentDetailsType = DatabaseDeploymentDetails::class;
  protected $databaseDeploymentDetailsDataType = '';
  protected $databaseDetailsType = DatabaseDetails::class;
  protected $databaseDetailsDataType = '';
  
  public $labels;
  protected $machineDetailsType = MachineDetails::class;
  protected $machineDetailsDataType = '';
  protected $performanceSamplesType = PerformanceSample::class;
  protected $performanceSamplesDataType = 'array';
  
  public $reportTime;
  
  public $traceToken;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCollectionType($collectionType)
  {
    $this->collectionType = $collectionType;
  }
  
  public function getCollectionType()
  {
    return $this->collectionType;
  }
  
  public function setDatabaseDeploymentDetails(DatabaseDeploymentDetails $databaseDeploymentDetails)
  {
    $this->databaseDeploymentDetails = $databaseDeploymentDetails;
  }
  
  public function getDatabaseDeploymentDetails()
  {
    return $this->databaseDeploymentDetails;
  }
  
  public function setDatabaseDetails(DatabaseDetails $databaseDetails)
  {
    $this->databaseDetails = $databaseDetails;
  }
  
  public function getDatabaseDetails()
  {
    return $this->databaseDetails;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMachineDetails(MachineDetails $machineDetails)
  {
    $this->machineDetails = $machineDetails;
  }
  
  public function getMachineDetails()
  {
    return $this->machineDetails;
  }
  
  public function setPerformanceSamples($performanceSamples)
  {
    $this->performanceSamples = $performanceSamples;
  }
  
  public function getPerformanceSamples()
  {
    return $this->performanceSamples;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setTraceToken($traceToken)
  {
    $this->traceToken = $traceToken;
  }
  
  public function getTraceToken()
  {
    return $this->traceToken;
  }
}


class_alias(AssetFrame::class, 'Google_Service_MigrationCenterAPI_AssetFrame');
