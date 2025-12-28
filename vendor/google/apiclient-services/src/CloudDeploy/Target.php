<?php


namespace Google\Service\CloudDeploy;

class Target extends \Google\Collection
{
  protected $collection_key = 'executionConfigs';
  
  public $annotations;
  protected $anthosClusterType = AnthosCluster::class;
  protected $anthosClusterDataType = '';
  protected $associatedEntitiesType = AssociatedEntities::class;
  protected $associatedEntitiesDataType = 'map';
  
  public $createTime;
  protected $customTargetType = CustomTarget::class;
  protected $customTargetDataType = '';
  
  public $deployParameters;
  
  public $description;
  
  public $etag;
  protected $executionConfigsType = ExecutionConfig::class;
  protected $executionConfigsDataType = 'array';
  protected $gkeType = GkeCluster::class;
  protected $gkeDataType = '';
  
  public $labels;
  protected $multiTargetType = MultiTarget::class;
  protected $multiTargetDataType = '';
  
  public $name;
  
  public $requireApproval;
  protected $runType = CloudRunLocation::class;
  protected $runDataType = '';
  
  public $targetId;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setAnthosCluster(AnthosCluster $anthosCluster)
  {
    $this->anthosCluster = $anthosCluster;
  }
  
  public function getAnthosCluster()
  {
    return $this->anthosCluster;
  }
  
  public function setAssociatedEntities($associatedEntities)
  {
    $this->associatedEntities = $associatedEntities;
  }
  
  public function getAssociatedEntities()
  {
    return $this->associatedEntities;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomTarget(CustomTarget $customTarget)
  {
    $this->customTarget = $customTarget;
  }
  
  public function getCustomTarget()
  {
    return $this->customTarget;
  }
  
  public function setDeployParameters($deployParameters)
  {
    $this->deployParameters = $deployParameters;
  }
  
  public function getDeployParameters()
  {
    return $this->deployParameters;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExecutionConfigs($executionConfigs)
  {
    $this->executionConfigs = $executionConfigs;
  }
  
  public function getExecutionConfigs()
  {
    return $this->executionConfigs;
  }
  
  public function setGke(GkeCluster $gke)
  {
    $this->gke = $gke;
  }
  
  public function getGke()
  {
    return $this->gke;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMultiTarget(MultiTarget $multiTarget)
  {
    $this->multiTarget = $multiTarget;
  }
  
  public function getMultiTarget()
  {
    return $this->multiTarget;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRequireApproval($requireApproval)
  {
    $this->requireApproval = $requireApproval;
  }
  
  public function getRequireApproval()
  {
    return $this->requireApproval;
  }
  
  public function setRun(CloudRunLocation $run)
  {
    $this->run = $run;
  }
  
  public function getRun()
  {
    return $this->run;
  }
  
  public function setTargetId($targetId)
  {
    $this->targetId = $targetId;
  }
  
  public function getTargetId()
  {
    return $this->targetId;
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


class_alias(Target::class, 'Google_Service_CloudDeploy_Target');
