<?php


namespace Google\Service\AndroidPublisher;

class ExternalAccountIds extends \Google\Model
{
  
  public $obfuscatedAccountId;
  
  public $obfuscatedProfileId;

  
  public function setObfuscatedAccountId($obfuscatedAccountId)
  {
    $this->obfuscatedAccountId = $obfuscatedAccountId;
  }
  
  public function getObfuscatedAccountId()
  {
    return $this->obfuscatedAccountId;
  }
  
  public function setObfuscatedProfileId($obfuscatedProfileId)
  {
    $this->obfuscatedProfileId = $obfuscatedProfileId;
  }
  
  public function getObfuscatedProfileId()
  {
    return $this->obfuscatedProfileId;
  }
}


class_alias(ExternalAccountIds::class, 'Google_Service_AndroidPublisher_ExternalAccountIds');
