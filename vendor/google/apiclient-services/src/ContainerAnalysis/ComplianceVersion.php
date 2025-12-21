<?php


namespace Google\Service\ContainerAnalysis;

class ComplianceVersion extends \Google\Model
{
  
  public $benchmarkDocument;
  
  public $cpeUri;
  
  public $version;

  
  public function setBenchmarkDocument($benchmarkDocument)
  {
    $this->benchmarkDocument = $benchmarkDocument;
  }
  
  public function getBenchmarkDocument()
  {
    return $this->benchmarkDocument;
  }
  
  public function setCpeUri($cpeUri)
  {
    $this->cpeUri = $cpeUri;
  }
  
  public function getCpeUri()
  {
    return $this->cpeUri;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ComplianceVersion::class, 'Google_Service_ContainerAnalysis_ComplianceVersion');
