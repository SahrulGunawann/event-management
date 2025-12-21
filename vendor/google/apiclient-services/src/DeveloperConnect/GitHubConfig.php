<?php


namespace Google\Service\DeveloperConnect;

class GitHubConfig extends \Google\Model
{
  
  public const GITHUB_APP_GIT_HUB_APP_UNSPECIFIED = 'GIT_HUB_APP_UNSPECIFIED';
  
  public const GITHUB_APP_DEVELOPER_CONNECT = 'DEVELOPER_CONNECT';
  
  public const GITHUB_APP_FIREBASE = 'FIREBASE';
  
  public const GITHUB_APP_GEMINI_CODE_ASSIST = 'GEMINI_CODE_ASSIST';
  
  public $appInstallationId;
  protected $authorizerCredentialType = OAuthCredential::class;
  protected $authorizerCredentialDataType = '';
  
  public $githubApp;
  
  public $installationUri;

  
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
  
  public function setGithubApp($githubApp)
  {
    $this->githubApp = $githubApp;
  }
  
  public function getGithubApp()
  {
    return $this->githubApp;
  }
  
  public function setInstallationUri($installationUri)
  {
    $this->installationUri = $installationUri;
  }
  
  public function getInstallationUri()
  {
    return $this->installationUri;
  }
}


class_alias(GitHubConfig::class, 'Google_Service_DeveloperConnect_GitHubConfig');
