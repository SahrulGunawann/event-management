<?php


namespace Google\Service\FirebaseHosting;

class LiveMigrationStep extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PREPARING = 'PREPARING';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_INCOMPLETE = 'INCOMPLETE';
  
  public const STATE_PROCESSING = 'PROCESSING';
  
  public const STATE_COMPLETE = 'COMPLETE';
  protected $collection_key = 'issues';
  protected $certVerificationType = CertVerification::class;
  protected $certVerificationDataType = '';
  protected $dnsUpdatesType = DnsUpdates::class;
  protected $dnsUpdatesDataType = '';
  protected $issuesType = Status::class;
  protected $issuesDataType = 'array';
  
  public $state;

  
  public function setCertVerification(CertVerification $certVerification)
  {
    $this->certVerification = $certVerification;
  }
  
  public function getCertVerification()
  {
    return $this->certVerification;
  }
  
  public function setDnsUpdates(DnsUpdates $dnsUpdates)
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(LiveMigrationStep::class, 'Google_Service_FirebaseHosting_LiveMigrationStep');
