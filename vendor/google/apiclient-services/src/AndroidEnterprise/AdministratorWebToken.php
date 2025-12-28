<?php


namespace Google\Service\AndroidEnterprise;

class AdministratorWebToken extends \Google\Model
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


class_alias(AdministratorWebToken::class, 'Google_Service_AndroidEnterprise_AdministratorWebToken');
