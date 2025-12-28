<?php


namespace Google\Service\Dataproc;

class RuntimeInfo extends \Google\Model
{
  protected $approximateUsageType = UsageMetrics::class;
  protected $approximateUsageDataType = '';
  protected $currentUsageType = UsageSnapshot::class;
  protected $currentUsageDataType = '';
  
  public $diagnosticOutputUri;
  
  public $endpoints;
  
  public $outputUri;
  protected $propertiesInfoType = PropertiesInfo::class;
  protected $propertiesInfoDataType = '';

  
  public function setApproximateUsage(UsageMetrics $approximateUsage)
  {
    $this->approximateUsage = $approximateUsage;
  }
  
  public function getApproximateUsage()
  {
    return $this->approximateUsage;
  }
  
  public function setCurrentUsage(UsageSnapshot $currentUsage)
  {
    $this->currentUsage = $currentUsage;
  }
  
  public function getCurrentUsage()
  {
    return $this->currentUsage;
  }
  
  public function setDiagnosticOutputUri($diagnosticOutputUri)
  {
    $this->diagnosticOutputUri = $diagnosticOutputUri;
  }
  
  public function getDiagnosticOutputUri()
  {
    return $this->diagnosticOutputUri;
  }
  
  public function setEndpoints($endpoints)
  {
    $this->endpoints = $endpoints;
  }
  
  public function getEndpoints()
  {
    return $this->endpoints;
  }
  
  public function setOutputUri($outputUri)
  {
    $this->outputUri = $outputUri;
  }
  
  public function getOutputUri()
  {
    return $this->outputUri;
  }
  
  public function setPropertiesInfo(PropertiesInfo $propertiesInfo)
  {
    $this->propertiesInfo = $propertiesInfo;
  }
  
  public function getPropertiesInfo()
  {
    return $this->propertiesInfo;
  }
}


class_alias(RuntimeInfo::class, 'Google_Service_Dataproc_RuntimeInfo');
