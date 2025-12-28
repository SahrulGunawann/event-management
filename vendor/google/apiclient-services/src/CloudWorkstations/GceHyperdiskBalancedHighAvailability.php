<?php


namespace Google\Service\CloudWorkstations;

class GceHyperdiskBalancedHighAvailability extends \Google\Model
{
  
  public const RECLAIM_POLICY_RECLAIM_POLICY_UNSPECIFIED = 'RECLAIM_POLICY_UNSPECIFIED';
  
  public const RECLAIM_POLICY_DELETE = 'DELETE';
  
  public const RECLAIM_POLICY_RETAIN = 'RETAIN';
  
  public $archiveTimeout;
  
  public $reclaimPolicy;
  
  public $sizeGb;
  
  public $sourceSnapshot;

  
  public function setArchiveTimeout($archiveTimeout)
  {
    $this->archiveTimeout = $archiveTimeout;
  }
  
  public function getArchiveTimeout()
  {
    return $this->archiveTimeout;
  }
  
  public function setReclaimPolicy($reclaimPolicy)
  {
    $this->reclaimPolicy = $reclaimPolicy;
  }
  
  public function getReclaimPolicy()
  {
    return $this->reclaimPolicy;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setSourceSnapshot($sourceSnapshot)
  {
    $this->sourceSnapshot = $sourceSnapshot;
  }
  
  public function getSourceSnapshot()
  {
    return $this->sourceSnapshot;
  }
}


class_alias(GceHyperdiskBalancedHighAvailability::class, 'Google_Service_CloudWorkstations_GceHyperdiskBalancedHighAvailability');
