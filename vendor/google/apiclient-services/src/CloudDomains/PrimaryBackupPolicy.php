<?php


namespace Google\Service\CloudDomains;

class PrimaryBackupPolicy extends \Google\Model
{
  protected $backupGeoTargetsType = GeoPolicy::class;
  protected $backupGeoTargetsDataType = '';
  protected $primaryTargetsType = HealthCheckTargets::class;
  protected $primaryTargetsDataType = '';
  
  public $trickleTraffic;

  
  public function setBackupGeoTargets(GeoPolicy $backupGeoTargets)
  {
    $this->backupGeoTargets = $backupGeoTargets;
  }
  
  public function getBackupGeoTargets()
  {
    return $this->backupGeoTargets;
  }
  
  public function setPrimaryTargets(HealthCheckTargets $primaryTargets)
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


class_alias(PrimaryBackupPolicy::class, 'Google_Service_CloudDomains_PrimaryBackupPolicy');
