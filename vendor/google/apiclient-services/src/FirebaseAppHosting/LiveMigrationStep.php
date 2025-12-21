<?php


namespace Google\Service\FirebaseAppHosting;

class LiveMigrationStep extends \Google\Collection
{
  
  public const STEP_STATE_STEP_STATE_UNSPECIFIED = 'STEP_STATE_UNSPECIFIED';
  
  public const STEP_STATE_PREPARING = 'PREPARING';
  
  public const STEP_STATE_PENDING = 'PENDING';
  
  public const STEP_STATE_INCOMPLETE = 'INCOMPLETE';
  
  public const STEP_STATE_PROCESSING = 'PROCESSING';
  
  public const STEP_STATE_COMPLETE = 'COMPLETE';
  protected $collection_key = 'relevantDomainStates';
  protected $dnsUpdatesType = DnsUpdates::class;
  protected $dnsUpdatesDataType = 'array';
  protected $issuesType = Status::class;
  protected $issuesDataType = 'array';
  
  public $relevantDomainStates;
  
  public $stepState;

  
  public function setDnsUpdates($dnsUpdates)
  {
    $this->dnsUpdates = $dnsUpdates;
  }
  
  public function getDnsUpdates()
  {
    return $this->dnsUpdates;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setRelevantDomainStates($relevantDomainStates)
  {
    $this->relevantDomainStates = $relevantDomainStates;
  }
  
  public function getRelevantDomainStates()
  {
    return $this->relevantDomainStates;
  }
  
  public function setStepState($stepState)
  {
    $this->stepState = $stepState;
  }
  
  public function getStepState()
  {
    return $this->stepState;
  }
}


class_alias(LiveMigrationStep::class, 'Google_Service_FirebaseAppHosting_LiveMigrationStep');
