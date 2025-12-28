<?php


namespace Google\Service\WorkloadManager;

class ResourceStatus extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  protected $collection_key = 'rulesNewerVersions';
  
  public $rulesNewerVersions;
  
  public $state;

  
  public function setRulesNewerVersions($rulesNewerVersions)
  {
    $this->rulesNewerVersions = $rulesNewerVersions;
  }
  
  public function getRulesNewerVersions()
  {
    return $this->rulesNewerVersions;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ResourceStatus::class, 'Google_Service_WorkloadManager_ResourceStatus');
