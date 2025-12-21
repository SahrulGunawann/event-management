<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaExchangeAppAttestAttestationResponse extends \Google\Model
{
  protected $appCheckTokenType = GoogleFirebaseAppcheckV1betaAppCheckToken::class;
  protected $appCheckTokenDataType = '';
  
  public $artifact;
  protected $attestationTokenType = GoogleFirebaseAppcheckV1betaAttestationTokenResponse::class;
  protected $attestationTokenDataType = '';

  
  public function setAppCheckToken(GoogleFirebaseAppcheckV1betaAppCheckToken $appCheckToken)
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
  
  public function setAttestationToken(GoogleFirebaseAppcheckV1betaAttestationTokenResponse $attestationToken)
  {
    $this->attestationToken = $attestationToken;
  }
  
  public function getAttestationToken()
  {
    return $this->attestationToken;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaExchangeAppAttestAttestationResponse::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaExchangeAppAttestAttestationResponse');
