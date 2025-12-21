<?php


namespace Google\Service\CloudKMS;

class DecryptResponse extends \Google\Model
{
  
  public const PROTECTION_LEVEL_PROTECTION_LEVEL_UNSPECIFIED = 'PROTECTION_LEVEL_UNSPECIFIED';
  
  public const PROTECTION_LEVEL_SOFTWARE = 'SOFTWARE';
  
  public const PROTECTION_LEVEL_HSM = 'HSM';
  
  public const PROTECTION_LEVEL_EXTERNAL = 'EXTERNAL';
  
  public const PROTECTION_LEVEL_EXTERNAL_VPC = 'EXTERNAL_VPC';
  
  public const PROTECTION_LEVEL_HSM_SINGLE_TENANT = 'HSM_SINGLE_TENANT';
  
  public $plaintext;
  
  public $plaintextCrc32c;
  
  public $protectionLevel;
  
  public $usedPrimary;

  
  public function setPlaintext($plaintext)
  {
    $this->plaintext = $plaintext;
  }
  
  public function getPlaintext()
  {
    return $this->plaintext;
  }
  
  public function setPlaintextCrc32c($plaintextCrc32c)
  {
    $this->plaintextCrc32c = $plaintextCrc32c;
  }
  
  public function getPlaintextCrc32c()
  {
    return $this->plaintextCrc32c;
  }
  
  public function setProtectionLevel($protectionLevel)
  {
    $this->protectionLevel = $protectionLevel;
  }
  
  public function getProtectionLevel()
  {
    return $this->protectionLevel;
  }
  
  public function setUsedPrimary($usedPrimary)
  {
    $this->usedPrimary = $usedPrimary;
  }
  
  public function getUsedPrimary()
  {
    return $this->usedPrimary;
  }
}


class_alias(DecryptResponse::class, 'Google_Service_CloudKMS_DecryptResponse');
