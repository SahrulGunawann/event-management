<?php


namespace Google\Service\Connectors;

class Oauth2JwtBearer extends \Google\Model
{
  protected $clientKeyType = Secret::class;
  protected $clientKeyDataType = '';
  protected $jwtClaimsType = JwtClaims::class;
  protected $jwtClaimsDataType = '';

  
  public function setClientKey(Secret $clientKey)
  {
    $this->clientKey = $clientKey;
  }
  
  public function getClientKey()
  {
    return $this->clientKey;
  }
  
  public function setJwtClaims(JwtClaims $jwtClaims)
  {
    $this->jwtClaims = $jwtClaims;
  }
  
  public function getJwtClaims()
  {
    return $this->jwtClaims;
  }
}


class_alias(Oauth2JwtBearer::class, 'Google_Service_Connectors_Oauth2JwtBearer');
