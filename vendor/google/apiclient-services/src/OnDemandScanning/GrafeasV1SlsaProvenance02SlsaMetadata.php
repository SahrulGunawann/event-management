<?php


namespace Google\Service\OnDemandScanning;

class GrafeasV1SlsaProvenance02SlsaMetadata extends \Google\Model
{
  
  public $buildFinishedOn;
  
  public $buildInvocationId;
  
  public $buildStartedOn;
  protected $completenessType = GrafeasV1SlsaProvenance02SlsaCompleteness::class;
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
  
  public function setCompleteness(GrafeasV1SlsaProvenance02SlsaCompleteness $completeness)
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


class_alias(GrafeasV1SlsaProvenance02SlsaMetadata::class, 'Google_Service_OnDemandScanning_GrafeasV1SlsaProvenance02SlsaMetadata');
