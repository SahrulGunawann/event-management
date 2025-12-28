<?php


namespace Google\Service\BackupforGKE;

class ClusterMetadata extends \Google\Model
{
  
  public $anthosVersion;
  
  public $backupCrdVersions;
  
  public $cluster;
  
  public $gkeVersion;
  
  public $k8sVersion;

  
  public function setAnthosVersion($anthosVersion)
  {
    $this->anthosVersion = $anthosVersion;
  }
  
  public function getAnthosVersion()
  {
    return $this->anthosVersion;
  }
  
  public function setBackupCrdVersions($backupCrdVersions)
  {
    $this->backupCrdVersions = $backupCrdVersions;
  }
  
  public function getBackupCrdVersions()
  {
    return $this->backupCrdVersions;
  }
  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
  }
  
  public function setGkeVersion($gkeVersion)
  {
    $this->gkeVersion = $gkeVersion;
  }
  
  public function getGkeVersion()
  {
    return $this->gkeVersion;
  }
  
  public function setK8sVersion($k8sVersion)
  {
    $this->k8sVersion = $k8sVersion;
  }
  
  public function getK8sVersion()
  {
    return $this->k8sVersion;
  }
}


class_alias(ClusterMetadata::class, 'Google_Service_BackupforGKE_ClusterMetadata');
