<?php


namespace Google\Service\CloudKMS;

class DecapsulateResponse extends \Google\Model
{
  
  public const PROTECTION_LEVEL_PROTECTION_LEVEL_UNSPECIFIED = 'PROTECTION_LEVEL_UNSPECIFIED';
  
  public const PROTECTION_LEVEL_SOFTWARE = 'SOFTWARE';
  
  public const PROTECTION_LEVEL_HSM = 'HSM';
  
  public const PROTECTION_LEVEL_EXTERNAL = 'EXTERNAL';
  
  public const PROTECTION_LEVEL_EXTERNAL_VPC = 'EXTERNAL_VPC';
  
  public const PROTECTION_LEVEL_HSM_SINGLE_TENANT = 'HSM_SINGLE_TENANT';
  
  public $name;
  
  public $protectionLevel;
  
  public $sharedSecret;
  
  public $sharedSecretCrc32c;
  
  public $verifiedCiphertextCrc32c;

  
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
  
  public function setSharedSecret($sharedSecret)
  {
    $this->sharedSecret = $sharedSecret;
  }
  
  public function getSharedSecret()
  {
    return $this->sharedSecret;
  }
  
  public function setSharedSecretCrc32c($sharedSecretCrc32c)
  {
    $this->sharedSecretCrc32c = $sharedSecretCrc32c;
  }
  
  public function getSharedSecretCrc32c()
  {
    return $this->sharedSecretCrc32c;
  }
  
  public function setVerifiedCiphertextCrc32c($verifiedCiphertextCrc32c)
  {
    $this->verifiedCiphertextCrc32c = $verifiedCiphertextCrc32c;
  }
  
  public function getVerifiedCiphertextCrc32c()
  {
    return $this->verifiedCiphertextCrc32c;
  }
}


class_alias(DecapsulateResponse::class, 'Google_Service_CloudKMS_DecapsulateResponse');
