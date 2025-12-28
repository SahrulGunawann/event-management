<?php


namespace Google\Service\DatabaseMigrationService;

class PrivateConnection extends \Google\Model
{
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_CREATED = 'CREATED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_FAILED_TO_DELETE = 'FAILED_TO_DELETE';
  
  public const STATE_DELETED = 'DELETED';
  
  public $createTime;
  
  public $displayName;
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $labels;
  
  public $name;
  protected $pscInterfaceConfigType = PscInterfaceConfig::class;
  protected $pscInterfaceConfigDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $updateTime;
  protected $vpcPeeringConfigType = VpcPeeringConfig::class;
  protected $vpcPeeringConfigDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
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
  
  public function setPscInterfaceConfig(PscInterfaceConfig $pscInterfaceConfig)
  {
    $this->pscInterfaceConfig = $pscInterfaceConfig;
  }
  
  public function getPscInterfaceConfig()
  {
    return $this->pscInterfaceConfig;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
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
  
  public function setVpcPeeringConfig(VpcPeeringConfig $vpcPeeringConfig)
  {
    $this->vpcPeeringConfig = $vpcPeeringConfig;
  }
  
  public function getVpcPeeringConfig()
  {
    return $this->vpcPeeringConfig;
  }
}


class_alias(PrivateConnection::class, 'Google_Service_DatabaseMigrationService_PrivateConnection');
