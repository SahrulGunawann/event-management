<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3AgentGitIntegrationSettingsGithubSettings extends \Google\Collection
{
  protected $collection_key = 'branches';
  
  public $accessToken;
  
  public $branches;
  
  public $displayName;
  
  public $repositoryUri;
  
  public $trackingBranch;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setBranches($branches)
  {
    $this->branches = $branches;
  }
  
  public function getBranches()
  {
    return $this->branches;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setRepositoryUri($repositoryUri)
  {
    $this->repositoryUri = $repositoryUri;
  }
  
  public function getRepositoryUri()
  {
    return $this->repositoryUri;
  }
  
  public function setTrackingBranch($trackingBranch)
  {
    $this->trackingBranch = $trackingBranch;
  }
  
  public function getTrackingBranch()
  {
    return $this->trackingBranch;
  }
}


class_alias(GoogleCloudDialogflowCxV3AgentGitIntegrationSettingsGithubSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3AgentGitIntegrationSettingsGithubSettings');
