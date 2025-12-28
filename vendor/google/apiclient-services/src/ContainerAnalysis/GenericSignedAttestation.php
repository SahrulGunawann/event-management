<?php


namespace Google\Service\ContainerAnalysis;

class GenericSignedAttestation extends \Google\Collection
{
  protected $collection_key = 'signatures';
  public $contentType;
  public $serializedPayload;
  protected $signaturesType = Signature::class;
  protected $signaturesDataType = 'array';

  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  public function getContentType()
  {
    return $this->contentType;
  }
  public function setSerializedPayload($serializedPayload)
  {
    $this->serializedPayload = $serializedPayload;
  }
  public function getSerializedPayload()
  {
    return $this->serializedPayload;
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


class_alias(GenericSignedAttestation::class, 'Google_Service_ContainerAnalysis_GenericSignedAttestation');
