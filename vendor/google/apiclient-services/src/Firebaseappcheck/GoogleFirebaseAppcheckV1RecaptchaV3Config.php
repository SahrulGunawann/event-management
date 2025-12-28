<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1RecaptchaV3Config extends \Google\Model
{
  
  public $minValidScore;
  
  public $name;
  
  public $siteSecret;
  
  public $siteSecretSet;
  
  public $tokenTtl;

  
  public function setMinValidScore($minValidScore)
  {
    $this->minValidScore = $minValidScore;
  }
  
  public function getMinValidScore()
  {
    return $this->minValidScore;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSiteSecret($siteSecret)
  {
    $this->siteSecret = $siteSecret;
  }
  
  public function getSiteSecret()
  {
    return $this->siteSecret;
  }
  
  public function setSiteSecretSet($siteSecretSet)
  {
    $this->siteSecretSet = $siteSecretSet;
  }
  
  public function getSiteSecretSet()
  {
    return $this->siteSecretSet;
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


class_alias(GoogleFirebaseAppcheckV1RecaptchaV3Config::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1RecaptchaV3Config');
