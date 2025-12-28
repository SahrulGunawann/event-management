<?php


namespace Google\Service\ContainerAnalysis;

class SBOMReferenceOccurrence extends \Google\Collection
{
  protected $collection_key = 'signatures';
  protected $payloadDataType = '';
  
  public $payloadType;
  protected $signaturesType = EnvelopeSignature::class;
  protected $signaturesDataType = 'array';

  
  public function setPayload(SbomReferenceIntotoPayload $payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setPayloadType($payloadType)
  {
    $this->payloadType = $payloadType;
  }
  
  public function getPayloadType()
  {
    return $this->payloadType;
  }
  
  public function setSignatures($signatures)
  {
    $this->signatures = $signatures;
  }
  
  public function getSignatures()
  {
    return $this->signatures;
  }
}


class_alias(SBOMReferenceOccurrence::class, 'Google_Service_ContainerAnalysis_SBOMReferenceOccurrence');
