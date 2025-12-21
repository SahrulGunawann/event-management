<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaPublicJwk extends \Google\Model
{
  
  public $alg;
  
  public $e;
  
  public $kid;
  
  public $kty;
  
  public $n;
  
  public $use;

  
  public function setAlg($alg)
  {
    $this->alg = $alg;
  }
  
  public function getAlg()
  {
    return $this->alg;
  }
  
  public function setE($e)
  {
    $this->e = $e;
  }
  
  public function getE()
  {
    return $this->e;
  }
  
  public function setKid($kid)
  {
    $this->kid = $kid;
  }
  
  public function getKid()
  {
    return $this->kid;
  }
  
  public function setKty($kty)
  {
    $this->kty = $kty;
  }
  
  public function getKty()
  {
    return $this->kty;
  }
  
  public function setN($n)
  {
    $this->n = $n;
  }
  
  public function getN()
  {
    return $this->n;
  }
  
  public function setUse($use)
  {
    $this->use = $use;
  }
  
  public function getUse()
  {
    return $this->use;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaPublicJwk::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaPublicJwk');
