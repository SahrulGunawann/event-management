<?php


namespace Google\Service\Parallelstore;

class Instance extends \Google\Collection
{
  
  public const DEPLOYMENT_TYPE_DEPLOYMENT_TYPE_UNSPECIFIED = 'DEPLOYMENT_TYPE_UNSPECIFIED';
  
  public const DEPLOYMENT_TYPE_SCRATCH = 'SCRATCH';
  
  public const DEPLOYMENT_TYPE_PERSISTENT = 'PERSISTENT';
  
  public const DIRECTORY_STRIPE_LEVEL_DIRECTORY_STRIPE_LEVEL_UNSPECIFIED = 'DIRECTORY_STRIPE_LEVEL_UNSPECIFIED';
  
  public const DIRECTORY_STRIPE_LEVEL_DIRECTORY_STRIPE_LEVEL_MIN = 'DIRECTORY_STRIPE_LEVEL_MIN';
  
  public const DIRECTORY_STRIPE_LEVEL_DIRECTORY_STRIPE_LEVEL_BALANCED = 'DIRECTORY_STRIPE_LEVEL_BALANCED';
  
  public const DIRECTORY_STRIPE_LEVEL_DIRECTORY_STRIPE_LEVEL_MAX = 'DIRECTORY_STRIPE_LEVEL_MAX';
  
  public const FILE_STRIPE_LEVEL_FILE_STRIPE_LEVEL_UNSPECIFIED = 'FILE_STRIPE_LEVEL_UNSPECIFIED';
  
  public const FILE_STRIPE_LEVEL_FILE_STRIPE_LEVEL_MIN = 'FILE_STRIPE_LEVEL_MIN';
  
  public const FILE_STRIPE_LEVEL_FILE_STRIPE_LEVEL_BALANCED = 'FILE_STRIPE_LEVEL_BALANCED';
  
  public const FILE_STRIPE_LEVEL_FILE_STRIPE_LEVEL_MAX = 'FILE_STRIPE_LEVEL_MAX';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_UPGRADING = 'UPGRADING';
  
  public const STATE_REPAIRING = 'REPAIRING';
  protected $collection_key = 'accessPoints';
  
  public $accessPoints;
  
  public $capacityGib;
  
  public $createTime;
  
  public $daosVersion;
  
  public $deploymentType;
  
  public $description;
  
  public $directoryStripeLevel;
  
  public $effectiveReservedIpRange;
  
  public $fileStripeLevel;
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $reservedIpRange;
  
  public $state;
  
  public $updateTime;

  
  public function setAccessPoints($accessPoints)
  {
    $this->accessPoints = $accessPoints;
  }
  
  public function getAccessPoints()
  {
    return $this->accessPoints;
  }
  
  public function setCapacityGib($capacityGib)
  {
    $this->capacityGib = $capacityGib;
  }
  
  public function getCapacityGib()
  {
    return $this->capacityGib;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDaosVersion($daosVersion)
  {
    $this->daosVersion = $daosVersion;
  }
  
  public function getDaosVersion()
  {
    return $this->daosVersion;
  }
  
  public function setDeploymentType($deploymentType)
  {
    $this->deploymentType = $deploymentType;
  }
  
  public function getDeploymentType()
  {
    return $this->deploymentType;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDirectoryStripeLevel($directoryStripeLevel)
  {
    $this->directoryStripeLevel = $directoryStripeLevel;
  }
  
  public function getDirectoryStripeLevel()
  {
    return $this->directoryStripeLevel;
  }
  
  public function setEffectiveReservedIpRange($effectiveReservedIpRange)
  {
    $this->effectiveReservedIpRange = $effectiveReservedIpRange;
  }
  
  public function getEffectiveReservedIpRange()
  {
    return $this->effectiveReservedIpRange;
  }
  
  public function setFileStripeLevel($fileStripeLevel)
  {
    $this->fileStripeLevel = $fileStripeLevel;
  }
  
  public function getFileStripeLevel()
  {
    return $this->fileStripeLevel;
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
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setReservedIpRange($reservedIpRange)
  {
    $this->reservedIpRange = $reservedIpRange;
  }
  
  public function getReservedIpRange()
  {
    return $this->reservedIpRange;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(Instance::class, 'Google_Service_Parallelstore_Instance');
