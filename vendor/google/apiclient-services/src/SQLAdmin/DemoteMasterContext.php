<?php


namespace Google\Service\SQLAdmin;

class DemoteMasterContext extends \Google\Model
{
  
  public $kind;
  
  public $masterInstanceName;
  protected $replicaConfigurationType = DemoteMasterConfiguration::class;
  protected $replicaConfigurationDataType = '';
  
  public $skipReplicationSetup;
  
  public $verifyGtidConsistency;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMasterInstanceName($masterInstanceName)
  {
    $this->masterInstanceName = $masterInstanceName;
  }
  
  public function getMasterInstanceName()
  {
    return $this->masterInstanceName;
  }
  
  public function setReplicaConfiguration(DemoteMasterConfiguration $replicaConfiguration)
  {
    $this->replicaConfiguration = $replicaConfiguration;
  }
  
  public function getReplicaConfiguration()
  {
    return $this->replicaConfiguration;
  }
  
  public function setSkipReplicationSetup($skipReplicationSetup)
  {
    $this->skipReplicationSetup = $skipReplicationSetup;
  }
  
  public function getSkipReplicationSetup()
  {
    return $this->skipReplicationSetup;
  }
  
  public function setVerifyGtidConsistency($verifyGtidConsistency)
  {
    $this->verifyGtidConsistency = $verifyGtidConsistency;
  }
  
  public function getVerifyGtidConsistency()
  {
    return $this->verifyGtidConsistency;
  }
}


class_alias(DemoteMasterContext::class, 'Google_Service_SQLAdmin_DemoteMasterContext');
