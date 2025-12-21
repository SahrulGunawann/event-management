<?php


namespace Google\Service\CloudShell;

class GenerateAccessTokenResponse extends \Google\Model
{
  
  public $accessToken;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
}


class_alias(GenerateAccessTokenResponse::class, 'Google_Service_CloudShell_GenerateAccessTokenResponse');
