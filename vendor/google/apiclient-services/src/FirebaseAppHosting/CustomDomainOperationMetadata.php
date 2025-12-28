<?php


namespace Google\Service\FirebaseAppHosting;

class CustomDomainOperationMetadata extends \Google\Collection
{
  
  public const CERT_STATE_CERT_STATE_UNSPECIFIED = 'CERT_STATE_UNSPECIFIED';
  
  public const CERT_STATE_CERT_PREPARING = 'CERT_PREPARING';
  
  public const CERT_STATE_CERT_VALIDATING = 'CERT_VALIDATING';
  
  public const CERT_STATE_CERT_PROPAGATING = 'CERT_PROPAGATING';
  
  public const CERT_STATE_CERT_ACTIVE = 'CERT_ACTIVE';
  
  public const CERT_STATE_CERT_EXPIRING_SOON = 'CERT_EXPIRING_SOON';
  
  public const CERT_STATE_CERT_EXPIRED = 'CERT_EXPIRED';
  
  public const HOST_STATE_HOST_STATE_UNSPECIFIED = 'HOST_STATE_UNSPECIFIED';
  
  public const HOST_STATE_HOST_UNHOSTED = 'HOST_UNHOSTED';
  
  public const HOST_STATE_HOST_UNREACHABLE = 'HOST_UNREACHABLE';
  
  public const HOST_STATE_HOST_NON_FAH = 'HOST_NON_FAH';
  
  public const HOST_STATE_HOST_CONFLICT = 'HOST_CONFLICT';
  
  public const HOST_STATE_HOST_WRONG_SHARD = 'HOST_WRONG_SHARD';
  
  public const HOST_STATE_HOST_ACTIVE = 'HOST_ACTIVE';
  
  public const OWNERSHIP_STATE_OWNERSHIP_STATE_UNSPECIFIED = 'OWNERSHIP_STATE_UNSPECIFIED';
  
  public const OWNERSHIP_STATE_OWNERSHIP_MISSING = 'OWNERSHIP_MISSING';
  
  public const OWNERSHIP_STATE_OWNERSHIP_UNREACHABLE = 'OWNERSHIP_UNREACHABLE';
  
  public const OWNERSHIP_STATE_OWNERSHIP_MISMATCH = 'OWNERSHIP_MISMATCH';
  
  public const OWNERSHIP_STATE_OWNERSHIP_CONFLICT = 'OWNERSHIP_CONFLICT';
  
  public const OWNERSHIP_STATE_OWNERSHIP_PENDING = 'OWNERSHIP_PENDING';
  
  public const OWNERSHIP_STATE_OWNERSHIP_ACTIVE = 'OWNERSHIP_ACTIVE';
  protected $collection_key = 'quickSetupUpdates';
  
  public $certState;
  
  public $hostState;
  protected $issuesType = Status::class;
  protected $issuesDataType = 'array';
  protected $liveMigrationStepsType = LiveMigrationStep::class;
  protected $liveMigrationStepsDataType = 'array';
  
  public $ownershipState;
  protected $quickSetupUpdatesType = DnsUpdates::class;
  protected $quickSetupUpdatesDataType = 'array';

  
  public function setCertState($certState)
  {
    $this->certState = $certState;
  }
  
  public function getCertState()
  {
    return $this->certState;
  }
  
  public function setHostState($hostState)
  {
    $this->hostState = $hostState;
  }
  
  public function getHostState()
  {
    return $this->hostState;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setLiveMigrationSteps($liveMigrationSteps)
  {
    $this->liveMigrationSteps = $liveMigrationSteps;
  }
  
  public function getLiveMigrationSteps()
  {
    return $this->liveMigrationSteps;
  }
  
  public function setOwnershipState($ownershipState)
  {
    $this->ownershipState = $ownershipState;
  }
  
  public function getOwnershipState()
  {
    return $this->ownershipState;
  }
  
  public function setQuickSetupUpdates($quickSetupUpdates)
  {
    $this->quickSetupUpdates = $quickSetupUpdates;
  }
  
  public function getQuickSetupUpdates()
  {
    return $this->quickSetupUpdates;
  }
}


class_alias(CustomDomainOperationMetadata::class, 'Google_Service_FirebaseAppHosting_CustomDomainOperationMetadata');
