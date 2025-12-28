<?php


namespace Google\Service\ContainerAnalysis;

class ComplianceNote extends \Google\Collection
{
  protected $collection_key = 'version';
  protected $cisBenchmarkType = CisBenchmark::class;
  protected $cisBenchmarkDataType = '';
  
  public $description;
  
  public $impact;
  
  public $rationale;
  
  public $remediation;
  
  public $scanInstructions;
  
  public $title;
  protected $versionType = ComplianceVersion::class;
  protected $versionDataType = 'array';

  
  public function setCisBenchmark(CisBenchmark $cisBenchmark)
  {
    $this->cisBenchmark = $cisBenchmark;
  }
  
  public function getCisBenchmark()
  {
    return $this->cisBenchmark;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setImpact($impact)
  {
    $this->impact = $impact;
  }
  
  public function getImpact()
  {
    return $this->impact;
  }
  
  public function setRationale($rationale)
  {
    $this->rationale = $rationale;
  }
  
  public function getRationale()
  {
    return $this->rationale;
  }
  
  public function setRemediation($remediation)
  {
    $this->remediation = $remediation;
  }
  
  public function getRemediation()
  {
    return $this->remediation;
  }
  
  public function setScanInstructions($scanInstructions)
  {
    $this->scanInstructions = $scanInstructions;
  }
  
  public function getScanInstructions()
  {
    return $this->scanInstructions;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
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


class_alias(ComplianceNote::class, 'Google_Service_ContainerAnalysis_ComplianceNote');
