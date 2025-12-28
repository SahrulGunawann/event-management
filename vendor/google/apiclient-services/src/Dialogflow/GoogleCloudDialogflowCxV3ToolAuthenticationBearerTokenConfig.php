<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolAuthenticationBearerTokenConfig extends \Google\Model
{
  
  public $secretVersionForToken;
  
  public $token;

  
  public function setSecretVersionForToken($secretVersionForToken)
  {
    $this->secretVersionForToken = $secretVersionForToken;
  }
  
  public function getSecretVersionForToken()
  {
    return $this->secretVersionForToken;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolAuthenticationBearerTokenConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolAuthenticationBearerTokenConfig');
