<?php


namespace Google\Service\CloudBuild;

class GitLabSecrets extends \Google\Model
{
  
  public $apiAccessTokenVersion;
  
  public $apiKeyVersion;
  
  public $readAccessTokenVersion;
  
  public $webhookSecretVersion;

  
  public function setApiAccessTokenVersion($apiAccessTokenVersion)
  {
    $this->apiAccessTokenVersion = $apiAccessTokenVersion;
  }
  
  public function getApiAccessTokenVersion()
  {
    return $this->apiAccessTokenVersion;
  }
  
  public function setApiKeyVersion($apiKeyVersion)
  {
    $this->apiKeyVersion = $apiKeyVersion;
  }
  
  public function getApiKeyVersion()
  {
    return $this->apiKeyVersion;
  }
  
  public function setReadAccessTokenVersion($readAccessTokenVersion)
  {
    $this->readAccessTokenVersion = $readAccessTokenVersion;
  }
  
  public function getReadAccessTokenVersion()
  {
    return $this->readAccessTokenVersion;
  }
  
  public function setWebhookSecretVersion($webhookSecretVersion)
  {
    $this->webhookSecretVersion = $webhookSecretVersion;
  }
  
  public function getWebhookSecretVersion()
  {
    return $this->webhookSecretVersion;
  }
}


class_alias(GitLabSecrets::class, 'Google_Service_CloudBuild_GitLabSecrets');
