<?php


namespace Google\Service\CloudHealthcare;

class ConsentArtifact extends \Google\Collection
{
  protected $collection_key = 'consentContentScreenshots';
  protected $consentContentScreenshotsType = Image::class;
  protected $consentContentScreenshotsDataType = 'array';
  
  public $consentContentVersion;
  protected $guardianSignatureType = Signature::class;
  protected $guardianSignatureDataType = '';
  
  public $metadata;
  
  public $name;
  
  public $userId;
  protected $userSignatureType = Signature::class;
  protected $userSignatureDataType = '';
  protected $witnessSignatureType = Signature::class;
  protected $witnessSignatureDataType = '';

  
  public function setConsentContentScreenshots($consentContentScreenshots)
  {
    $this->consentContentScreenshots = $consentContentScreenshots;
  }
  
  public function getConsentContentScreenshots()
  {
    return $this->consentContentScreenshots;
  }
  
  public function setConsentContentVersion($consentContentVersion)
  {
    $this->consentContentVersion = $consentContentVersion;
  }
  
  public function getConsentContentVersion()
  {
    return $this->consentContentVersion;
  }
  
  public function setGuardianSignature(Signature $guardianSignature)
  {
    $this->guardianSignature = $guardianSignature;
  }
  
  public function getGuardianSignature()
  {
    return $this->guardianSignature;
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
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
  
  public function setUserSignature(Signature $userSignature)
  {
    $this->userSignature = $userSignature;
  }
  
  public function getUserSignature()
  {
    return $this->userSignature;
  }
  
  public function setWitnessSignature(Signature $witnessSignature)
  {
    $this->witnessSignature = $witnessSignature;
  }
  
  public function getWitnessSignature()
  {
    return $this->witnessSignature;
  }
}


class_alias(ConsentArtifact::class, 'Google_Service_CloudHealthcare_ConsentArtifact');
