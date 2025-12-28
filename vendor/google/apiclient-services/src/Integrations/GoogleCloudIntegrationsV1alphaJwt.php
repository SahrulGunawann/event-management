<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaJwt extends \Google\Model
{
  
  public $jwt;
  
  public $jwtHeader;
  
  public $jwtPayload;
  
  public $secret;

  
  public function setJwt($jwt)
  {
    $this->jwt = $jwt;
  }
  
  public function getJwt()
  {
    return $this->jwt;
  }
  
  public function setJwtHeader($jwtHeader)
  {
    $this->jwtHeader = $jwtHeader;
  }
  
  public function getJwtHeader()
  {
    return $this->jwtHeader;
  }
  
  public function setJwtPayload($jwtPayload)
  {
    $this->jwtPayload = $jwtPayload;
  }
  
  public function getJwtPayload()
  {
    return $this->jwtPayload;
  }
  
  public function setSecret($secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaJwt::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaJwt');
