<?php


namespace Google\Service\CloudBuild;

class GitHubEnterpriseSecrets extends \Google\Model
{
  
  public $oauthClientIdName;
  
  public $oauthClientIdVersionName;
  
  public $oauthSecretName;
  
  public $oauthSecretVersionName;
  
  public $privateKeyName;
  
  public $privateKeyVersionName;
  
  public $webhookSecretName;
  
  public $webhookSecretVersionName;

  
  public function setOauthClientIdName($oauthClientIdName)
  {
    $this->oauthClientIdName = $oauthClientIdName;
  }
  
  public function getOauthClientIdName()
  {
    return $this->oauthClientIdName;
  }
  
  public function setOauthClientIdVersionName($oauthClientIdVersionName)
  {
    $this->oauthClientIdVersionName = $oauthClientIdVersionName;
  }
  
  public function getOauthClientIdVersionName()
  {
    return $this->oauthClientIdVersionName;
  }
  
  public function setOauthSecretName($oauthSecretName)
  {
    $this->oauthSecretName = $oauthSecretName;
  }
  
  public function getOauthSecretName()
  {
    return $this->oauthSecretName;
  }
  
  public function setOauthSecretVersionName($oauthSecretVersionName)
  {
    $this->oauthSecretVersionName = $oauthSecretVersionName;
  }
  
  public function getOauthSecretVersionName()
  {
    return $this->oauthSecretVersionName;
  }
  
  public function setPrivateKeyName($privateKeyName)
  {
    $this->privateKeyName = $privateKeyName;
  }
  
  public function getPrivateKeyName()
  {
    return $this->privateKeyName;
  }
  
  public function setPrivateKeyVersionName($privateKeyVersionName)
  {
    $this->privateKeyVersionName = $privateKeyVersionName;
  }
  
  public function getPrivateKeyVersionName()
  {
    return $this->privateKeyVersionName;
  }
  
  public function setWebhookSecretName($webhookSecretName)
  {
    $this->webhookSecretName = $webhookSecretName;
  }
  
  public function getWebhookSecretName()
  {
    return $this->webhookSecretName;
  }
  
  public function setWebhookSecretVersionName($webhookSecretVersionName)
  {
    $this->webhookSecretVersionName = $webhookSecretVersionName;
  }
  
  public function getWebhookSecretVersionName()
  {
    return $this->webhookSecretVersionName;
  }
}


class_alias(GitHubEnterpriseSecrets::class, 'Google_Service_CloudBuild_GitHubEnterpriseSecrets');
