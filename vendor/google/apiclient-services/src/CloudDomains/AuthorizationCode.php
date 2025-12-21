<?php


namespace Google\Service\CloudDomains;

class AuthorizationCode extends \Google\Model
{
  
  public $code;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
}


class_alias(AuthorizationCode::class, 'Google_Service_CloudDomains_AuthorizationCode');
