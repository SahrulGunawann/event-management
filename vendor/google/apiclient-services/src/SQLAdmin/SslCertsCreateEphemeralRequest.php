<?php


namespace Google\Service\SQLAdmin;

class SslCertsCreateEphemeralRequest extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "accessToken" => "access_token",
        "publicKey" => "public_key",
  ];
  
  public $accessToken;
  
  public $publicKey;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setPublicKey($publicKey)
  {
    $this->publicKey = $publicKey;
  }
  
  public function getPublicKey()
  {
    return $this->publicKey;
  }
}


class_alias(SslCertsCreateEphemeralRequest::class, 'Google_Service_SQLAdmin_SslCertsCreateEphemeralRequest');
