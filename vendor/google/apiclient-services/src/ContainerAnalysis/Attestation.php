<?php


namespace Google\Service\ContainerAnalysis;

class Attestation extends \Google\Model
{
  protected $genericSignedAttestationType = GenericSignedAttestation::class;
  protected $genericSignedAttestationDataType = '';
  protected $pgpSignedAttestationType = PgpSignedAttestation::class;
  protected $pgpSignedAttestationDataType = '';

  
  public function setGenericSignedAttestation(GenericSignedAttestation $genericSignedAttestation)
  {
    $this->genericSignedAttestation = $genericSignedAttestation;
  }
  
  public function getGenericSignedAttestation()
  {
    return $this->genericSignedAttestation;
  }
  
  public function setPgpSignedAttestation(PgpSignedAttestation $pgpSignedAttestation)
  {
    $this->pgpSignedAttestation = $pgpSignedAttestation;
  }
  
  public function getPgpSignedAttestation()
  {
    return $this->pgpSignedAttestation;
  }
}


class_alias(Attestation::class, 'Google_Service_ContainerAnalysis_Attestation');
