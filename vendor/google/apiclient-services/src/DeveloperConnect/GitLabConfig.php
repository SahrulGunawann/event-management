<?php


namespace Google\Service\DeveloperConnect;

class GitLabConfig extends \Google\Model
{
  protected $authorizerCredentialType = UserCredential::class;
  protected $authorizerCredentialDataType = '';
  protected $readAuthorizerCredentialType = UserCredential::class;
  protected $readAuthorizerCredentialDataType = '';
  
  public $webhookSecretSecretVersion;

  
  public function setAuthorizerCredential(UserCredential $authorizerCredential)
  {
    $this->authorizerCredential = $authorizerCredential;
  }
  
  public function getAuthorizerCredential()
  {
    return $this->authorizerCredential;
  }
  
  public function setReadAuthorizerCredential(UserCredential $readAuthorizerCredential)
  {
    $this->readAuthorizerCredential = $readAuthorizerCredential;
  }
  
  public function getReadAuthorizerCredential()
  {
    return $this->readAuthorizerCredential;
  }
  
  public function setWebhookSecretSecretVersion($webhookSecretSecretVersion)
  {
    $this->webhookSecretSecretVersion = $webhookSecretSecretVersion;
  }
  
  public function getWebhookSecretSecretVersion()
  {
    return $this->webhookSecretSecretVersion;
  }
}


class_alias(GitLabConfig::class, 'Google_Service_DeveloperConnect_GitLabConfig');
