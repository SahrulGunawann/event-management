<?php


namespace Google\Service\SQLAdmin;

class GenerateEphemeralCertRequest extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "accessToken" => "access_token",
        "publicKey" => "public_key",
  ];
  
  public $accessToken;
  
  public $publicKey;
  
  public $readTime;
  
  public $validDuration;

  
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
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setValidDuration($validDuration)
  {
    $this->validDuration = $validDuration;
  }
  
  public function getValidDuration()
  {
    return $this->validDuration;
  }
}


class_alias(GenerateEphemeralCertRequest::class, 'Google_Service_SQLAdmin_GenerateEphemeralCertRequest');
