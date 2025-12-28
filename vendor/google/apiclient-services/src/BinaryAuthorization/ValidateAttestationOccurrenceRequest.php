<?php


namespace Google\Service\BinaryAuthorization;

class ValidateAttestationOccurrenceRequest extends \Google\Model
{
  protected $attestationType = AttestationOccurrence::class;
  protected $attestationDataType = '';
  
  public $occurrenceNote;
  
  public $occurrenceResourceUri;

  
  public function setAttestation(AttestationOccurrence $attestation)
  {
    $this->attestation = $attestation;
  }
  
  public function getAttestation()
  {
    return $this->attestation;
  }
  
  public function setOccurrenceNote($occurrenceNote)
  {
    $this->occurrenceNote = $occurrenceNote;
  }
  
  public function getOccurrenceNote()
  {
    return $this->occurrenceNote;
  }
  
  public function setOccurrenceResourceUri($occurrenceResourceUri)
  {
    $this->occurrenceResourceUri = $occurrenceResourceUri;
  }
  
  public function getOccurrenceResourceUri()
  {
    return $this->occurrenceResourceUri;
  }
}


class_alias(ValidateAttestationOccurrenceRequest::class, 'Google_Service_BinaryAuthorization_ValidateAttestationOccurrenceRequest');
