<?php


namespace Google\Service\SQLAdmin;

class ReplicaConfiguration extends \Google\Model
{
  
  public $cascadableReplica;
  
  public $failoverTarget;
  
  public $kind;
  protected $mysqlReplicaConfigurationType = MySqlReplicaConfiguration::class;
  protected $mysqlReplicaConfigurationDataType = '';

  
  public function setCascadableReplica($cascadableReplica)
  {
    $this->cascadableReplica = $cascadableReplica;
  }
  
  public function getCascadableReplica()
  {
    return $this->cascadableReplica;
  }
  
  public function setFailoverTarget($failoverTarget)
  {
    $this->failoverTarget = $failoverTarget;
  }
  
  public function getFailoverTarget()
  {
    return $this->failoverTarget;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMysqlReplicaConfiguration(MySqlReplicaConfiguration $mysqlReplicaConfiguration)
  {
    $this->mysqlReplicaConfiguration = $mysqlReplicaConfiguration;
  }
  
  public function getMysqlReplicaConfiguration()
  {
    return $this->mysqlReplicaConfiguration;
  }
}


class_alias(ReplicaConfiguration::class, 'Google_Service_SQLAdmin_ReplicaConfiguration');
