<?php


namespace Google\Service\Dns;

class RRSetRoutingPolicyPrimaryBackupPolicy extends \Google\Model
{
  protected $backupGeoTargetsType = RRSetRoutingPolicyGeoPolicy::class;
  protected $backupGeoTargetsDataType = '';
  
  public $kind;
  protected $primaryTargetsType = RRSetRoutingPolicyHealthCheckTargets::class;
  protected $primaryTargetsDataType = '';
  
  public $trickleTraffic;

  
  public function setBackupGeoTargets(RRSetRoutingPolicyGeoPolicy $backupGeoTargets)
  {
    $this->backupGeoTargets = $backupGeoTargets;
  }
  
  public function getBackupGeoTargets()
  {
    return $this->backupGeoTargets;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPrimaryTargets(RRSetRoutingPolicyHealthCheckTargets $primaryTargets)
  {
    $this->primaryTargets = $primaryTargets;
  }
  
  public function getPrimaryTargets()
  {
    return $this->primaryTargets;
  }
  public function setTrickleTraffic($trickleTraffic)
  {
    $this->trickleTraffic = $trickleTraffic;
  }
  public function getTrickleTraffic()
  {
    return $this->trickleTraffic;
  }
}


class_alias(RRSetRoutingPolicyPrimaryBackupPolicy::class, 'Google_Service_Dns_RRSetRoutingPolicyPrimaryBackupPolicy');
