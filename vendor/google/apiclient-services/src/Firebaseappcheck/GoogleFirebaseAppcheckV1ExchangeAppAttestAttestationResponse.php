<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ExchangeAppAttestAttestationResponse extends \Google\Model
{
  protected $appCheckTokenType = GoogleFirebaseAppcheckV1AppCheckToken::class;
  protected $appCheckTokenDataType = '';
  
  public $artifact;

  
  public function setAppCheckToken(GoogleFirebaseAppcheckV1AppCheckToken $appCheckToken)
  {
    $this->appCheckToken = $appCheckToken;
  }
  
  public function getAppCheckToken()
  {
    return $this->appCheckToken;
  }
  
  public function setArtifact($artifact)
  {
    $this->artifact = $artifact;
  }
  
  public function getArtifact()
  {
    return $this->artifact;
  }
}


class_alias(GoogleFirebaseAppcheckV1ExchangeAppAttestAttestationResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ExchangeAppAttestAttestationResponse');
