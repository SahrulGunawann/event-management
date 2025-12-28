<?php


namespace Google\Service\Dataproc;

class AutoscalingPolicy extends \Google\Model
{
  
  public const CLUSTER_TYPE_CLUSTER_TYPE_UNSPECIFIED = 'CLUSTER_TYPE_UNSPECIFIED';
  
  public const CLUSTER_TYPE_STANDARD = 'STANDARD';
  
  public const CLUSTER_TYPE_ZERO_SCALE = 'ZERO_SCALE';
  protected $basicAlgorithmType = BasicAutoscalingAlgorithm::class;
  protected $basicAlgorithmDataType = '';
  
  public $clusterType;
  
  public $id;
  
  public $labels;
  
  public $name;
  protected $secondaryWorkerConfigType = InstanceGroupAutoscalingPolicyConfig::class;
  protected $secondaryWorkerConfigDataType = '';
  protected $workerConfigType = InstanceGroupAutoscalingPolicyConfig::class;
  protected $workerConfigDataType = '';

  
  public function setBasicAlgorithm(BasicAutoscalingAlgorithm $basicAlgorithm)
  {
    $this->basicAlgorithm = $basicAlgorithm;
  }
  
  public function getBasicAlgorithm()
  {
    return $this->basicAlgorithm;
  }
  
  public function setClusterType($clusterType)
  {
    $this->clusterType = $clusterType;
  }
  
  public function getClusterType()
  {
    return $this->clusterType;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSecondaryWorkerConfig(InstanceGroupAutoscalingPolicyConfig $secondaryWorkerConfig)
  {
    $this->secondaryWorkerConfig = $secondaryWorkerConfig;
  }
  
  public function getSecondaryWorkerConfig()
  {
    return $this->secondaryWorkerConfig;
  }
  
  public function setWorkerConfig(InstanceGroupAutoscalingPolicyConfig $workerConfig)
  {
    $this->workerConfig = $workerConfig;
  }
  
  public function getWorkerConfig()
  {
    return $this->workerConfig;
  }
}


class_alias(AutoscalingPolicy::class, 'Google_Service_Dataproc_AutoscalingPolicy');
