<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolAuthentication extends \Google\Model
{
  protected $apiKeyConfigType = GoogleCloudDialogflowCxV3ToolAuthenticationApiKeyConfig::class;
  protected $apiKeyConfigDataType = '';
  protected $bearerTokenConfigType = GoogleCloudDialogflowCxV3ToolAuthenticationBearerTokenConfig::class;
  protected $bearerTokenConfigDataType = '';
  protected $oauthConfigType = GoogleCloudDialogflowCxV3ToolAuthenticationOAuthConfig::class;
  protected $oauthConfigDataType = '';
  protected $serviceAccountAuthConfigType = GoogleCloudDialogflowCxV3ToolAuthenticationServiceAccountAuthConfig::class;
  protected $serviceAccountAuthConfigDataType = '';
  protected $serviceAgentAuthConfigType = GoogleCloudDialogflowCxV3ToolAuthenticationServiceAgentAuthConfig::class;
  protected $serviceAgentAuthConfigDataType = '';

  
  public function setApiKeyConfig(GoogleCloudDialogflowCxV3ToolAuthenticationApiKeyConfig $apiKeyConfig)
  {
    $this->apiKeyConfig = $apiKeyConfig;
  }
  
  public function getApiKeyConfig()
  {
    return $this->apiKeyConfig;
  }
  
  public function setBearerTokenConfig(GoogleCloudDialogflowCxV3ToolAuthenticationBearerTokenConfig $bearerTokenConfig)
  {
    $this->bearerTokenConfig = $bearerTokenConfig;
  }
  
  public function getBearerTokenConfig()
  {
    return $this->bearerTokenConfig;
  }
  
  public function setOauthConfig(GoogleCloudDialogflowCxV3ToolAuthenticationOAuthConfig $oauthConfig)
  {
    $this->oauthConfig = $oauthConfig;
  }
  
  public function getOauthConfig()
  {
    return $this->oauthConfig;
  }
  
  public function setServiceAccountAuthConfig(GoogleCloudDialogflowCxV3ToolAuthenticationServiceAccountAuthConfig $serviceAccountAuthConfig)
  {
    $this->serviceAccountAuthConfig = $serviceAccountAuthConfig;
  }
  
  public function getServiceAccountAuthConfig()
  {
    return $this->serviceAccountAuthConfig;
  }
  
  public function setServiceAgentAuthConfig(GoogleCloudDialogflowCxV3ToolAuthenticationServiceAgentAuthConfig $serviceAgentAuthConfig)
  {
    $this->serviceAgentAuthConfig = $serviceAgentAuthConfig;
  }
  
  public function getServiceAgentAuthConfig()
  {
    return $this->serviceAgentAuthConfig;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolAuthentication::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolAuthentication');
