<?php


namespace Google\Service\ContainerAnalysis;

class FixableTotalByDigest extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_MINIMAL = 'MINIMAL';
  
  public const SEVERITY_LOW = 'LOW';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public $fixableCount;
  
  public $resourceUri;
  
  public $severity;
  
  public $totalCount;

  
  public function setFixableCount($fixableCount)
  {
    $this->fixableCount = $fixableCount;
  }
  
  public function getFixableCount()
  {
    return $this->fixableCount;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setTotalCount($totalCount)
  {
    $this->totalCount = $totalCount;
  }
  
  public function getTotalCount()
  {
    return $this->totalCount;
  }
}


class_alias(FixableTotalByDigest::class, 'Google_Service_ContainerAnalysis_FixableTotalByDigest');
