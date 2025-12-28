<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1PrivatePasswordLeakVerification extends \Google\Collection
{
  protected $collection_key = 'encryptedLeakMatchPrefixes';
  
  public $encryptedLeakMatchPrefixes;
  
  public $encryptedUserCredentialsHash;
  
  public $lookupHashPrefix;
  
  public $reencryptedUserCredentialsHash;

  
  public function setEncryptedLeakMatchPrefixes($encryptedLeakMatchPrefixes)
  {
    $this->encryptedLeakMatchPrefixes = $encryptedLeakMatchPrefixes;
  }
  
  public function getEncryptedLeakMatchPrefixes()
  {
    return $this->encryptedLeakMatchPrefixes;
  }
  
  public function setEncryptedUserCredentialsHash($encryptedUserCredentialsHash)
  {
    $this->encryptedUserCredentialsHash = $encryptedUserCredentialsHash;
  }
  
  public function getEncryptedUserCredentialsHash()
  {
    return $this->encryptedUserCredentialsHash;
  }
  
  public function setLookupHashPrefix($lookupHashPrefix)
  {
    $this->lookupHashPrefix = $lookupHashPrefix;
  }
  
  public function getLookupHashPrefix()
  {
    return $this->lookupHashPrefix;
  }
  
  public function setReencryptedUserCredentialsHash($reencryptedUserCredentialsHash)
  {
    $this->reencryptedUserCredentialsHash = $reencryptedUserCredentialsHash;
  }
  
  public function getReencryptedUserCredentialsHash()
  {
    return $this->reencryptedUserCredentialsHash;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1PrivatePasswordLeakVerification::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1PrivatePasswordLeakVerification');
