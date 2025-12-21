<?php


namespace Google\Service\ContainerAnalysis;

class Details extends \Google\Model
{
  protected $attestationType = Attestation::class;
  protected $attestationDataType = '';

  
  public function setAttestation(Attestation $attestation)
  {
    $this->attestation = $attestation;
  }
  
  public function getAttestation()
  {
    return $this->attestation;
  }
}


class_alias(Details::class, 'Google_Service_ContainerAnalysis_Details');
