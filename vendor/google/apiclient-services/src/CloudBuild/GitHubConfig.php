<?php


namespace Google\Service\CloudBuild;

class GitHubConfig extends \Google\Model
{
  
  public $appInstallationId;
  protected $authorizerCredentialType = OAuthCredential::class;
  protected $authorizerCredentialDataType = '';

  
  public function setAppInstallationId($appInstallationId)
  {
    $this->appInstallationId = $appInstallationId;
  }
  
  public function getAppInstallationId()
  {
    return $this->appInstallationId;
  }
  
  public function setAuthorizerCredential(OAuthCredential $authorizerCredential)
  {
    $this->authorizerCredential = $authorizerCredential;
  }
  
  public function getAuthorizerCredential()
  {
    return $this->authorizerCredential;
  }
}


class_alias(GitHubConfig::class, 'Google_Service_CloudBuild_GitHubConfig');
