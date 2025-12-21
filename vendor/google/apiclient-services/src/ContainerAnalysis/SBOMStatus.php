<?php


namespace Google\Service\ContainerAnalysis;

class SBOMStatus extends \Google\Model
{
  
  public const SBOM_STATE_SBOM_STATE_UNSPECIFIED = 'SBOM_STATE_UNSPECIFIED';
  
  public const SBOM_STATE_PENDING = 'PENDING';
  
  public const SBOM_STATE_COMPLETE = 'COMPLETE';
  
  public $error;
  
  public $sbomState;

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setSbomState($sbomState)
  {
    $this->sbomState = $sbomState;
  }
  
  public function getSbomState()
  {
    return $this->sbomState;
  }
}


class_alias(SBOMStatus::class, 'Google_Service_ContainerAnalysis_SBOMStatus');
