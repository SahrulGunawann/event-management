<?php


namespace Google\Service\WorkspaceEvents;

class SecurityScheme extends \Google\Model
{
  protected $apiKeySecuritySchemeType = APIKeySecurityScheme::class;
  protected $apiKeySecuritySchemeDataType = '';
  protected $httpAuthSecuritySchemeType = HTTPAuthSecurityScheme::class;
  protected $httpAuthSecuritySchemeDataType = '';
  protected $mtlsSecuritySchemeType = MutualTlsSecurityScheme::class;
  protected $mtlsSecuritySchemeDataType = '';
  protected $oauth2SecuritySchemeType = OAuth2SecurityScheme::class;
  protected $oauth2SecuritySchemeDataType = '';
  protected $openIdConnectSecuritySchemeType = OpenIdConnectSecurityScheme::class;
  protected $openIdConnectSecuritySchemeDataType = '';

  
  public function setApiKeySecurityScheme(APIKeySecurityScheme $apiKeySecurityScheme)
  {
    $this->apiKeySecurityScheme = $apiKeySecurityScheme;
  }
  
  public function getApiKeySecurityScheme()
  {
    return $this->apiKeySecurityScheme;
  }
  
  public function setHttpAuthSecurityScheme(HTTPAuthSecurityScheme $httpAuthSecurityScheme)
  {
    $this->httpAuthSecurityScheme = $httpAuthSecurityScheme;
  }
  
  public function getHttpAuthSecurityScheme()
  {
    return $this->httpAuthSecurityScheme;
  }
  
  public function setMtlsSecurityScheme(MutualTlsSecurityScheme $mtlsSecurityScheme)
  {
    $this->mtlsSecurityScheme = $mtlsSecurityScheme;
  }
  
  public function getMtlsSecurityScheme()
  {
    return $this->mtlsSecurityScheme;
  }
  
  public function setOauth2SecurityScheme(OAuth2SecurityScheme $oauth2SecurityScheme)
  {
    $this->oauth2SecurityScheme = $oauth2SecurityScheme;
  }
  
  public function getOauth2SecurityScheme()
  {
    return $this->oauth2SecurityScheme;
  }
  
  public function setOpenIdConnectSecurityScheme(OpenIdConnectSecurityScheme $openIdConnectSecurityScheme)
  {
    $this->openIdConnectSecurityScheme = $openIdConnectSecurityScheme;
  }
  
  public function getOpenIdConnectSecurityScheme()
  {
    return $this->openIdConnectSecurityScheme;
  }
}


class_alias(SecurityScheme::class, 'Google_Service_WorkspaceEvents_SecurityScheme');
