<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaRecaptchaEnterpriseConfig extends \Google\Model
{
  
  public $name;
  
  public $siteKey;
  
  public $tokenTtl;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSiteKey($siteKey)
  {
    $this->siteKey = $siteKey;
  }
  
  public function getSiteKey()
  {
    return $this->siteKey;
  }
  
  public function setTokenTtl($tokenTtl)
  {
    $this->tokenTtl = $tokenTtl;
  }
  
  public function getTokenTtl()
  {
    return $this->tokenTtl;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaRecaptchaEnterpriseConfig::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaRecaptchaEnterpriseConfig');
