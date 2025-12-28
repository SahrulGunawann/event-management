<?php


namespace Google\Service\WorkloadManager;

class SapDiscovery extends \Google\Model
{
  protected $applicationLayerType = SapDiscoveryComponent::class;
  protected $applicationLayerDataType = '';
  protected $databaseLayerType = SapDiscoveryComponent::class;
  protected $databaseLayerDataType = '';
  protected $metadataType = SapDiscoveryMetadata::class;
  protected $metadataDataType = '';
  
  public $projectNumber;
  
  public $systemId;
  
  public $updateTime;
  
  public $useDrReconciliation;
  protected $workloadPropertiesType = SapDiscoveryWorkloadProperties::class;
  protected $workloadPropertiesDataType = '';

  
  public function setApplicationLayer(SapDiscoveryComponent $applicationLayer)
  {
    $this->applicationLayer = $applicationLayer;
  }
  
  public function getApplicationLayer()
  {
    return $this->applicationLayer;
  }
  
  public function setDatabaseLayer(SapDiscoveryComponent $databaseLayer)
  {
    $this->databaseLayer = $databaseLayer;
  }
  
  public function getDatabaseLayer()
  {
    return $this->databaseLayer;
  }
  
  public function setMetadata(SapDiscoveryMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setProjectNumber($projectNumber)
  {
    $this->projectNumber = $projectNumber;
  }
  
  public function getProjectNumber()
  {
    return $this->projectNumber;
  }
  
  public function setSystemId($systemId)
  {
    $this->systemId = $systemId;
  }
  
  public function getSystemId()
  {
    return $this->systemId;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUseDrReconciliation($useDrReconciliation)
  {
    $this->useDrReconciliation = $useDrReconciliation;
  }
  
  public function getUseDrReconciliation()
  {
    return $this->useDrReconciliation;
  }
  
  public function setWorkloadProperties(SapDiscoveryWorkloadProperties $workloadProperties)
  {
    $this->workloadProperties = $workloadProperties;
  }
  
  public function getWorkloadProperties()
  {
    return $this->workloadProperties;
  }
}


class_alias(SapDiscovery::class, 'Google_Service_WorkloadManager_SapDiscovery');
