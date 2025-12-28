<?php


namespace Google\Service\CloudHealthcare;

class Consent extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_ARCHIVED = 'ARCHIVED';
  
  public const STATE_REVOKED = 'REVOKED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_REJECTED = 'REJECTED';
  protected $collection_key = 'policies';
  
  public $consentArtifact;
  
  public $expireTime;
  
  public $metadata;
  
  public $name;
  protected $policiesType = GoogleCloudHealthcareV1ConsentPolicy::class;
  protected $policiesDataType = 'array';
  
  public $revisionCreateTime;
  
  public $revisionId;
  
  public $state;
  
  public $ttl;
  
  public $userId;

  
  public function setConsentArtifact($consentArtifact)
  {
    $this->consentArtifact = $consentArtifact;
  }
  
  public function getConsentArtifact()
  {
    return $this->consentArtifact;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
  
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTtl($ttl)
  {
    $this->ttl = $ttl;
  }
  
  public function getTtl()
  {
    return $this->ttl;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(Consent::class, 'Google_Service_CloudHealthcare_Consent');
