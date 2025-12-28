<?php


namespace Google\Service\Walletobjects;

class JwtResource extends \Google\Model
{
  
  public $jwt;

  
  public function setJwt($jwt)
  {
    $this->jwt = $jwt;
  }
  
  public function getJwt()
  {
    return $this->jwt;
  }
}


class_alias(JwtResource::class, 'Google_Service_Walletobjects_JwtResource');
