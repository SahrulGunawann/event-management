<?php


namespace Google\Service\CloudShell;

class StartEnvironmentRequest extends \Google\Collection
{
  protected $collection_key = 'publicKeys';
  
  public $accessToken;
  
  public $publicKeys;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setPublicKeys($publicKeys)
  {
    $this->publicKeys = $publicKeys;
  }
  
  public function getPublicKeys()
  {
    return $this->publicKeys;
  }
}


class_alias(StartEnvironmentRequest::class, 'Google_Service_CloudShell_StartEnvironmentRequest');
