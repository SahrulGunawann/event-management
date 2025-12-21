<?php


namespace Google\Service\ContainerAnalysis;

class CisBenchmark extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_MINIMAL = 'MINIMAL';
  
  public const SEVERITY_LOW = 'LOW';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public $profileLevel;
  
  public $severity;

  
  public function setProfileLevel($profileLevel)
  {
    $this->profileLevel = $profileLevel;
  }
  
  public function getProfileLevel()
  {
    return $this->profileLevel;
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


class_alias(CisBenchmark::class, 'Google_Service_ContainerAnalysis_CisBenchmark');
