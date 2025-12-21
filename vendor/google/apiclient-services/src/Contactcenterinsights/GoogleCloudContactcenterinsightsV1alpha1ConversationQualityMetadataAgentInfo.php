<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ConversationQualityMetadataAgentInfo extends \Google\Collection
{
  
  public const AGENT_TYPE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const AGENT_TYPE_HUMAN_AGENT = 'HUMAN_AGENT';
  
  public const AGENT_TYPE_AUTOMATED_AGENT = 'AUTOMATED_AGENT';
  
  public const AGENT_TYPE_END_USER = 'END_USER';
  
  public const AGENT_TYPE_ANY_AGENT = 'ANY_AGENT';
  protected $collection_key = 'teams';
  
  public $agentId;
  
  public $agentType;
  
  public $deploymentDisplayName;
  
  public $deploymentId;
  
  public $displayName;
  
  public $dispositionCode;
  
  public $location;
  
  public $team;
  
  public $teams;
  
  public $versionDisplayName;
  
  public $versionId;

  
  public function setAgentId($agentId)
  {
    $this->agentId = $agentId;
  }
  
  public function getAgentId()
  {
    return $this->agentId;
  }
  
  public function setAgentType($agentType)
  {
    $this->agentType = $agentType;
  }
  
  public function getAgentType()
  {
    return $this->agentType;
  }
  
  public function setDeploymentDisplayName($deploymentDisplayName)
  {
    $this->deploymentDisplayName = $deploymentDisplayName;
  }
  
  public function getDeploymentDisplayName()
  {
    return $this->deploymentDisplayName;
  }
  
  public function setDeploymentId($deploymentId)
  {
    $this->deploymentId = $deploymentId;
  }
  
  public function getDeploymentId()
  {
    return $this->deploymentId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDispositionCode($dispositionCode)
  {
    $this->dispositionCode = $dispositionCode;
  }
  
  public function getDispositionCode()
  {
    return $this->dispositionCode;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setTeam($team)
  {
    $this->team = $team;
  }
  
  public function getTeam()
  {
    return $this->team;
  }
  
  public function setTeams($teams)
  {
    $this->teams = $teams;
  }
  
  public function getTeams()
  {
    return $this->teams;
  }
  
  public function setVersionDisplayName($versionDisplayName)
  {
    $this->versionDisplayName = $versionDisplayName;
  }
  
  public function getVersionDisplayName()
  {
    return $this->versionDisplayName;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1ConversationQualityMetadataAgentInfo::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ConversationQualityMetadataAgentInfo');
