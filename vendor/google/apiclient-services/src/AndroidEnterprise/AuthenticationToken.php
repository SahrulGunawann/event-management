<?php


namespace Google\Service\AndroidEnterprise;

class AuthenticationToken extends \Google\Model
{
  
  public $token;

  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(AuthenticationToken::class, 'Google_Service_AndroidEnterprise_AuthenticationToken');
