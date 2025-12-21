<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ExchangePlayIntegrityTokenRequest extends \Google\Model
{
  
  public $limitedUse;
  
  public $playIntegrityToken;

  
  public function setLimitedUse($limitedUse)
  {
    $this->limitedUse = $limitedUse;
  }
  
  public function getLimitedUse()
  {
    return $this->limitedUse;
  }
  
  public function setPlayIntegrityToken($playIntegrityToken)
  {
    $this->playIntegrityToken = $playIntegrityToken;
  }
  
  public function getPlayIntegrityToken()
  {
    return $this->playIntegrityToken;
  }
}


class_alias(GoogleFirebaseAppcheckV1ExchangePlayIntegrityTokenRequest::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ExchangePlayIntegrityTokenRequest');
