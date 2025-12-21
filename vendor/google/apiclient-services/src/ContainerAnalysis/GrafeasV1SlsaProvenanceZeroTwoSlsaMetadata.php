<?php


namespace Google\Service\ContainerAnalysis;

class GrafeasV1SlsaProvenanceZeroTwoSlsaMetadata extends \Google\Model
{
  
  public $buildFinishedOn;
  
  public $buildInvocationId;
  
  public $buildStartedOn;
  protected $completenessType = GrafeasV1SlsaProvenanceZeroTwoSlsaCompleteness::class;
  protected $completenessDataType = '';
  
  public $reproducible;

  
  public function setBuildFinishedOn($buildFinishedOn)
  {
    $this->buildFinishedOn = $buildFinishedOn;
  }
  
  public function getBuildFinishedOn()
  {
    return $this->buildFinishedOn;
  }
  
  public function setBuildInvocationId($buildInvocationId)
  {
    $this->buildInvocationId = $buildInvocationId;
  }
  
  public function getBuildInvocationId()
  {
    return $this->buildInvocationId;
  }
  
  public function setBuildStartedOn($buildStartedOn)
  {
    $this->buildStartedOn = $buildStartedOn;
  }
  
  public function getBuildStartedOn()
  {
    return $this->buildStartedOn;
  }
  
  public function setCompleteness(GrafeasV1SlsaProvenanceZeroTwoSlsaCompleteness $completeness)
  {
    $this->completeness = $completeness;
  }
  
  public function getCompleteness()
  {
    return $this->completeness;
  }
  
  public function setReproducible($reproducible)
  {
    $this->reproducible = $reproducible;
  }
  
  public function getReproducible()
  {
    return $this->reproducible;
  }
}


class_alias(GrafeasV1SlsaProvenanceZeroTwoSlsaMetadata::class, 'Google_Service_ContainerAnalysis_GrafeasV1SlsaProvenanceZeroTwoSlsaMetadata');
