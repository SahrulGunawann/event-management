<?php


namespace Google\Service\ContainerAnalysis;

class UpgradeDistribution extends \Google\Collection
{
  protected $collection_key = 'cve';
  
  public $classification;
  
  public $cpeUri;
  
  public $cve;
  
  public $severity;

  
  public function setClassification($classification)
  {
    $this->classification = $classification;
  }
  
  public function getClassification()
  {
    return $this->classification;
  }
  
  public function setCpeUri($cpeUri)
  {
    $this->cpeUri = $cpeUri;
  }
  
  public function getCpeUri()
  {
    return $this->cpeUri;
  }
  
  public function setCve($cve)
  {
    $this->cve = $cve;
  }
  
  public function getCve()
  {
    return $this->cve;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(UpgradeDistribution::class, 'Google_Service_ContainerAnalysis_UpgradeDistribution');
