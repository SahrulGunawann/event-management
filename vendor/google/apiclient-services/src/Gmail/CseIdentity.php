<?php


namespace Google\Service\Gmail;

class CseIdentity extends \Google\Model
{
  
  public $emailAddress;
  
  public $primaryKeyPairId;
  protected $signAndEncryptKeyPairsType = SignAndEncryptKeyPairs::class;
  protected $signAndEncryptKeyPairsDataType = '';

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setPrimaryKeyPairId($primaryKeyPairId)
  {
    $this->primaryKeyPairId = $primaryKeyPairId;
  }
  
  public function getPrimaryKeyPairId()
  {
    return $this->primaryKeyPairId;
  }
  
  public function setSignAndEncryptKeyPairs(SignAndEncryptKeyPairs $signAndEncryptKeyPairs)
  {
    $this->signAndEncryptKeyPairs = $signAndEncryptKeyPairs;
  }
  
  public function getSignAndEncryptKeyPairs()
  {
    return $this->signAndEncryptKeyPairs;
  }
}


class_alias(CseIdentity::class, 'Google_Service_Gmail_CseIdentity');
