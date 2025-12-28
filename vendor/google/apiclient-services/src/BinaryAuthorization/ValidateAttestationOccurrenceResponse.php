<?php


namespace Google\Service\BinaryAuthorization;

class ValidateAttestationOccurrenceResponse extends \Google\Model
{
  
  public const RESULT_RESULT_UNSPECIFIED = 'RESULT_UNSPECIFIED';
  
  public const RESULT_VERIFIED = 'VERIFIED';
  
  public const RESULT_ATTESTATION_NOT_VERIFIABLE = 'ATTESTATION_NOT_VERIFIABLE';
  
  public $denialReason;
  
  public $result;

  
  public function setDenialReason($denialReason)
  {
    $this->denialReason = $denialReason;
  }
  
  public function getDenialReason()
  {
    return $this->denialReason;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(ValidateAttestationOccurrenceResponse::class, 'Google_Service_BinaryAuthorization_ValidateAttestationOccurrenceResponse');
