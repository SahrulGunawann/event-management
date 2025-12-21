<?php


namespace Google\Service\DeveloperConnect;

class Connection extends \Google\Model
{
  
  public $annotations;
  protected $bitbucketCloudConfigType = BitbucketCloudConfig::class;
  protected $bitbucketCloudConfigDataType = '';
  protected $bitbucketDataCenterConfigType = BitbucketDataCenterConfig::class;
  protected $bitbucketDataCenterConfigDataType = '';
  
  public $createTime;
  protected $cryptoKeyConfigType = CryptoKeyConfig::class;
  protected $cryptoKeyConfigDataType = '';
  
  public $deleteTime;
  
  public $disabled;
  
  public $etag;
  protected $gitProxyConfigType = GitProxyConfig::class;
  protected $gitProxyConfigDataType = '';
  protected $githubConfigType = GitHubConfig::class;
  protected $githubConfigDataType = '';
  protected $githubEnterpriseConfigType = GitHubEnterpriseConfig::class;
  protected $githubEnterpriseConfigDataType = '';
  protected $gitlabConfigType = GitLabConfig::class;
  protected $gitlabConfigDataType = '';
  protected $gitlabEnterpriseConfigType = GitLabEnterpriseConfig::class;
  protected $gitlabEnterpriseConfigDataType = '';
  protected $installationStateType = InstallationState::class;
  protected $installationStateDataType = '';
  
  public $labels;
  
  public $name;
  
  public $reconciling;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setBitbucketCloudConfig(BitbucketCloudConfig $bitbucketCloudConfig)
  {
    $this->bitbucketCloudConfig = $bitbucketCloudConfig;
  }
  
  public function getBitbucketCloudConfig()
  {
    return $this->bitbucketCloudConfig;
  }
  
  public function setBitbucketDataCenterConfig(BitbucketDataCenterConfig $bitbucketDataCenterConfig)
  {
    $this->bitbucketDataCenterConfig = $bitbucketDataCenterConfig;
  }
  
  public function getBitbucketDataCenterConfig()
  {
    return $this->bitbucketDataCenterConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyConfig(CryptoKeyConfig $cryptoKeyConfig)
  {
    $this->cryptoKeyConfig = $cryptoKeyConfig;
  }
  
  public function getCryptoKeyConfig()
  {
    return $this->cryptoKeyConfig;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGitProxyConfig(GitProxyConfig $gitProxyConfig)
  {
    $this->gitProxyConfig = $gitProxyConfig;
  }
  
  public function getGitProxyConfig()
  {
    return $this->gitProxyConfig;
  }
  
  public function setGithubConfig(GitHubConfig $githubConfig)
  {
    $this->githubConfig = $githubConfig;
  }
  
  public function getGithubConfig()
  {
    return $this->githubConfig;
  }
  
  public function setGithubEnterpriseConfig(GitHubEnterpriseConfig $githubEnterpriseConfig)
  {
    $this->githubEnterpriseConfig = $githubEnterpriseConfig;
  }
  
  public function getGithubEnterpriseConfig()
  {
    return $this->githubEnterpriseConfig;
  }
  
  public function setGitlabConfig(GitLabConfig $gitlabConfig)
  {
    $this->gitlabConfig = $gitlabConfig;
  }
  
  public function getGitlabConfig()
  {
    return $this->gitlabConfig;
  }
  
  public function setGitlabEnterpriseConfig(GitLabEnterpriseConfig $gitlabEnterpriseConfig)
  {
    $this->gitlabEnterpriseConfig = $gitlabEnterpriseConfig;
  }
  
  public function getGitlabEnterpriseConfig()
  {
    return $this->gitlabEnterpriseConfig;
  }
  
  public function setInstallationState(InstallationState $installationState)
  {
    $this->installationState = $installationState;
  }
  
  public function getInstallationState()
  {
    return $this->installationState;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Connection::class, 'Google_Service_DeveloperConnect_Connection');
