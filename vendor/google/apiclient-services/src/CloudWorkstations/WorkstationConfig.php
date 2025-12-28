<?php


namespace Google\Service\CloudWorkstations;

class WorkstationConfig extends \Google\Collection
{
  protected $collection_key = 'replicaZones';
  protected $allowedPortsType = PortRange::class;
  protected $allowedPortsDataType = 'array';
  
  public $annotations;
  protected $conditionsType = Status::class;
  protected $conditionsDataType = 'array';
  protected $containerType = Container::class;
  protected $containerDataType = '';
  
  public $createTime;
  
  public $degraded;
  
  public $deleteTime;
  
  public $disableTcpConnections;
  
  public $displayName;
  
  public $enableAuditAgent;
  protected $encryptionKeyType = CustomerEncryptionKey::class;
  protected $encryptionKeyDataType = '';
  protected $ephemeralDirectoriesType = EphemeralDirectory::class;
  protected $ephemeralDirectoriesDataType = 'array';
  
  public $etag;
  
  public $grantWorkstationAdminRoleOnCreate;
  protected $hostType = Host::class;
  protected $hostDataType = '';
  
  public $idleTimeout;
  
  public $labels;
  
  public $maxUsableWorkstations;
  
  public $name;
  protected $persistentDirectoriesType = PersistentDirectory::class;
  protected $persistentDirectoriesDataType = 'array';
  protected $readinessChecksType = ReadinessCheck::class;
  protected $readinessChecksDataType = 'array';
  
  public $reconciling;
  
  public $replicaZones;
  
  public $runningTimeout;
  
  public $uid;
  
  public $updateTime;

  
  public function setAllowedPorts($allowedPorts)
  {
    $this->allowedPorts = $allowedPorts;
  }
  
  public function getAllowedPorts()
  {
    return $this->allowedPorts;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setContainer(Container $container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDegraded($degraded)
  {
    $this->degraded = $degraded;
  }
  
  public function getDegraded()
  {
    return $this->degraded;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setDisableTcpConnections($disableTcpConnections)
  {
    $this->disableTcpConnections = $disableTcpConnections;
  }
  
  public function getDisableTcpConnections()
  {
    return $this->disableTcpConnections;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnableAuditAgent($enableAuditAgent)
  {
    $this->enableAuditAgent = $enableAuditAgent;
  }
  
  public function getEnableAuditAgent()
  {
    return $this->enableAuditAgent;
  }
  
  public function setEncryptionKey(CustomerEncryptionKey $encryptionKey)
  {
    $this->encryptionKey = $encryptionKey;
  }
  
  public function getEncryptionKey()
  {
    return $this->encryptionKey;
  }
  
  public function setEphemeralDirectories($ephemeralDirectories)
  {
    $this->ephemeralDirectories = $ephemeralDirectories;
  }
  
  public function getEphemeralDirectories()
  {
    return $this->ephemeralDirectories;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setGrantWorkstationAdminRoleOnCreate($grantWorkstationAdminRoleOnCreate)
  {
    $this->grantWorkstationAdminRoleOnCreate = $grantWorkstationAdminRoleOnCreate;
  }
  
  public function getGrantWorkstationAdminRoleOnCreate()
  {
    return $this->grantWorkstationAdminRoleOnCreate;
  }
  
  public function setHost(Host $host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setIdleTimeout($idleTimeout)
  {
    $this->idleTimeout = $idleTimeout;
  }
  
  public function getIdleTimeout()
  {
    return $this->idleTimeout;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMaxUsableWorkstations($maxUsableWorkstations)
  {
    $this->maxUsableWorkstations = $maxUsableWorkstations;
  }
  
  public function getMaxUsableWorkstations()
  {
    return $this->maxUsableWorkstations;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPersistentDirectories($persistentDirectories)
  {
    $this->persistentDirectories = $persistentDirectories;
  }
  
  public function getPersistentDirectories()
  {
    return $this->persistentDirectories;
  }
  
  public function setReadinessChecks($readinessChecks)
  {
    $this->readinessChecks = $readinessChecks;
  }
  
  public function getReadinessChecks()
  {
    return $this->readinessChecks;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setReplicaZones($replicaZones)
  {
    $this->replicaZones = $replicaZones;
  }
  
  public function getReplicaZones()
  {
    return $this->replicaZones;
  }
  
  public function setRunningTimeout($runningTimeout)
  {
    $this->runningTimeout = $runningTimeout;
  }
  
  public function getRunningTimeout()
  {
    return $this->runningTimeout;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(WorkstationConfig::class, 'Google_Service_CloudWorkstations_WorkstationConfig');
