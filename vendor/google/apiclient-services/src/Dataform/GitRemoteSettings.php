<?php


namespace Google\Service\Dataform;

class GitRemoteSettings extends \Google\Model
{
  
  public const TOKEN_STATUS_TOKEN_STATUS_UNSPECIFIED = 'TOKEN_STATUS_UNSPECIFIED';
  
  public const TOKEN_STATUS_NOT_FOUND = 'NOT_FOUND';
  
  public const TOKEN_STATUS_INVALID = 'INVALID';
  
  public const TOKEN_STATUS_VALID = 'VALID';
  
  public $authenticationTokenSecretVersion;
  
  public $defaultBranch;
  protected $sshAuthenticationConfigType = SshAuthenticationConfig::class;
  protected $sshAuthenticationConfigDataType = '';
  
  public $tokenStatus;
  
  public $url;

  
  public function setAuthenticationTokenSecretVersion($authenticationTokenSecretVersion)
  {
    $this->authenticationTokenSecretVersion = $authenticationTokenSecretVersion;
  }
  
  public function getAuthenticationTokenSecretVersion()
  {
    return $this->authenticationTokenSecretVersion;
  }
  
  public function setDefaultBranch($defaultBranch)
  {
    $this->defaultBranch = $defaultBranch;
  }
  
  public function getDefaultBranch()
  {
    return $this->defaultBranch;
  }
  
  public function setSshAuthenticationConfig(SshAuthenticationConfig $sshAuthenticationConfig)
  {
    $this->sshAuthenticationConfig = $sshAuthenticationConfig;
  }
  
  public function getSshAuthenticationConfig()
  {
    return $this->sshAuthenticationConfig;
  }
  
  public function setTokenStatus($tokenStatus)
  {
    $this->tokenStatus = $tokenStatus;
  }
  
  public function getTokenStatus()
  {
    return $this->tokenStatus;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GitRemoteSettings::class, 'Google_Service_Dataform_GitRemoteSettings');
