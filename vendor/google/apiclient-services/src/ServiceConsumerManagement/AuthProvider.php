<?php


namespace Google\Service\ServiceConsumerManagement;

class AuthProvider extends \Google\Collection
{
  protected $collection_key = 'jwtLocations';
  
  public $audiences;
  
  public $authorizationUrl;
  
  public $id;
  
  public $issuer;
  
  public $jwksUri;
  protected $jwtLocationsType = JwtLocation::class;
  protected $jwtLocationsDataType = 'array';

  
  public function setAudiences($audiences)
  {
    $this->audiences = $audiences;
  }
  
  public function getAudiences()
  {
    return $this->audiences;
  }
  
  public function setAuthorizationUrl($authorizationUrl)
  {
    $this->authorizationUrl = $authorizationUrl;
  }
  
  public function getAuthorizationUrl()
  {
    return $this->authorizationUrl;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIssuer($issuer)
  {
    $this->issuer = $issuer;
  }
  
  public function getIssuer()
  {
    return $this->issuer;
  }
  
  public function setJwksUri($jwksUri)
  {
    $this->jwksUri = $jwksUri;
  }
  
  public function getJwksUri()
  {
    return $this->jwksUri;
  }
  
  public function setJwtLocations($jwtLocations)
  {
    $this->jwtLocations = $jwtLocations;
  }
  
  public function getJwtLocations()
  {
    return $this->jwtLocations;
  }
}


class_alias(AuthProvider::class, 'Google_Service_ServiceConsumerManagement_AuthProvider');
