<?php


namespace Google\Service\CloudKMS;

class RawEncryptResponse extends \Google\Model
{
  
  public const PROTECTION_LEVEL_PROTECTION_LEVEL_UNSPECIFIED = 'PROTECTION_LEVEL_UNSPECIFIED';
  
  public const PROTECTION_LEVEL_SOFTWARE = 'SOFTWARE';
  
  public const PROTECTION_LEVEL_HSM = 'HSM';
  
  public const PROTECTION_LEVEL_EXTERNAL = 'EXTERNAL';
  
  public const PROTECTION_LEVEL_EXTERNAL_VPC = 'EXTERNAL_VPC';
  
  public const PROTECTION_LEVEL_HSM_SINGLE_TENANT = 'HSM_SINGLE_TENANT';
  
  public $ciphertext;
  
  public $ciphertextCrc32c;
  
  public $initializationVector;
  
  public $initializationVectorCrc32c;
  
  public $name;
  
  public $protectionLevel;
  
  public $tagLength;
  
  public $verifiedAdditionalAuthenticatedDataCrc32c;
  
  public $verifiedInitializationVectorCrc32c;
  
  public $verifiedPlaintextCrc32c;

  
  public function setCiphertext($ciphertext)
  {
    $this->ciphertext = $ciphertext;
  }
  
  public function getCiphertext()
  {
    return $this->ciphertext;
  }
  
  public function setCiphertextCrc32c($ciphertextCrc32c)
  {
    $this->ciphertextCrc32c = $ciphertextCrc32c;
  }
  
  public function getCiphertextCrc32c()
  {
    return $this->ciphertextCrc32c;
  }
  
  public function setInitializationVector($initializationVector)
  {
    $this->initializationVector = $initializationVector;
  }
  
  public function getInitializationVector()
  {
    return $this->initializationVector;
  }
  
  public function setInitializationVectorCrc32c($initializationVectorCrc32c)
  {
    $this->initializationVectorCrc32c = $initializationVectorCrc32c;
  }
  
  public function getInitializationVectorCrc32c()
  {
    return $this->initializationVectorCrc32c;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProtectionLevel($protectionLevel)
  {
    $this->protectionLevel = $protectionLevel;
  }
  
  public function getProtectionLevel()
  {
    return $this->protectionLevel;
  }
  
  public function setTagLength($tagLength)
  {
    $this->tagLength = $tagLength;
  }
  
  public function getTagLength()
  {
    return $this->tagLength;
  }
  
  public function setVerifiedAdditionalAuthenticatedDataCrc32c($verifiedAdditionalAuthenticatedDataCrc32c)
  {
    $this->verifiedAdditionalAuthenticatedDataCrc32c = $verifiedAdditionalAuthenticatedDataCrc32c;
  }
  
  public function getVerifiedAdditionalAuthenticatedDataCrc32c()
  {
    return $this->verifiedAdditionalAuthenticatedDataCrc32c;
  }
  
  public function setVerifiedInitializationVectorCrc32c($verifiedInitializationVectorCrc32c)
  {
    $this->verifiedInitializationVectorCrc32c = $verifiedInitializationVectorCrc32c;
  }
  
  public function getVerifiedInitializationVectorCrc32c()
  {
    return $this->verifiedInitializationVectorCrc32c;
  }
  
  public function setVerifiedPlaintextCrc32c($verifiedPlaintextCrc32c)
  {
    $this->verifiedPlaintextCrc32c = $verifiedPlaintextCrc32c;
  }
  
  public function getVerifiedPlaintextCrc32c()
  {
    return $this->verifiedPlaintextCrc32c;
  }
}


class_alias(RawEncryptResponse::class, 'Google_Service_CloudKMS_RawEncryptResponse');
