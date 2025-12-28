<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1AuthConfigOauth2JwtBearer extends \Google\Model
{
  protected $clientKeyType = GoogleCloudConnectorsV1Secret::class;
  protected $clientKeyDataType = '';
  protected $jwtClaimsType = GoogleCloudConnectorsV1AuthConfigOauth2JwtBearerJwtClaims::class;
  protected $jwtClaimsDataType = '';

  
  public function setClientKey(GoogleCloudConnectorsV1Secret $clientKey)
  {
    $this->clientKey = $clientKey;
  }
  
  public function getClientKey()
  {
    return $this->clientKey;
  }
  
  public function setJwtClaims(GoogleCloudConnectorsV1AuthConfigOauth2JwtBearerJwtClaims $jwtClaims)
  {
    $this->jwtClaims = $jwtClaims;
  }
  
  public function getJwtClaims()
  {
    return $this->jwtClaims;
  }
}


class_alias(GoogleCloudConnectorsV1AuthConfigOauth2JwtBearer::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1AuthConfigOauth2JwtBearer');
