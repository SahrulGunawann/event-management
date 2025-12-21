<?php


namespace Google\Service\BinaryAuthorization;

class AttestationOccurrence extends \Google\Collection
{
  protected $collection_key = 'signatures';
  protected $jwtsType = Jwt::class;
  protected $jwtsDataType = 'array';
  
  public $serializedPayload;
  protected $signaturesType = Signature::class;
  protected $signaturesDataType = 'array';

  
  public function setJwts($jwts)
  {
    $this->jwts = $jwts;
  }
  
  public function getJwts()
  {
    return $this->jwts;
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


class_alias(AttestationOccurrence::class, 'Google_Service_BinaryAuthorization_AttestationOccurrence');
