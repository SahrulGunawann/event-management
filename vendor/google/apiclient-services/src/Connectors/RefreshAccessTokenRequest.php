<?php


namespace Google\Service\Connectors;

class RefreshAccessTokenRequest extends \Google\Model
{
  
  public $refreshToken;

  
  public function setRefreshToken($refreshToken)
  {
    $this->refreshToken = $refreshToken;
  }
  
  public function getRefreshToken()
  {
    return $this->refreshToken;
  }
}


class_alias(RefreshAccessTokenRequest::class, 'Google_Service_Connectors_RefreshAccessTokenRequest');
