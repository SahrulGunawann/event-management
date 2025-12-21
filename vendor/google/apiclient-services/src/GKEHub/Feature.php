<?php


namespace Google\Service\GKEHub;

class Feature extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $createTime;
  
  public $deleteTime;
  protected $fleetDefaultMemberConfigType = CommonFleetDefaultMemberConfigSpec::class;
  protected $fleetDefaultMemberConfigDataType = '';
  
  public $labels;
  protected $membershipSpecsType = MembershipFeatureSpec::class;
  protected $membershipSpecsDataType = 'map';
  protected $membershipStatesType = MembershipFeatureState::class;
  protected $membershipStatesDataType = 'map';
  
  public $name;
  protected $resourceStateType = FeatureResourceState::class;
  protected $resourceStateDataType = '';
  protected $scopeSpecsType = ScopeFeatureSpec::class;
  protected $scopeSpecsDataType = 'map';
  protected $scopeStatesType = ScopeFeatureState::class;
  protected $scopeStatesDataType = 'map';
  protected $specType = CommonFeatureSpec::class;
  protected $specDataType = '';
  protected $stateType = CommonFeatureState::class;
  protected $stateDataType = '';
  
  public $unreachable;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setFleetDefaultMemberConfig(CommonFleetDefaultMemberConfigSpec $fleetDefaultMemberConfig)
  {
    $this->fleetDefaultMemberConfig = $fleetDefaultMemberConfig;
  }
  
  public function getFleetDefaultMemberConfig()
  {
    return $this->fleetDefaultMemberConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMembershipSpecs($membershipSpecs)
  {
    $this->membershipSpecs = $membershipSpecs;
  }
  
  public function getMembershipSpecs()
  {
    return $this->membershipSpecs;
  }
  
  public function setMembershipStates($membershipStates)
  {
    $this->membershipStates = $membershipStates;
  }
  
  public function getMembershipStates()
  {
    return $this->membershipStates;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceState(FeatureResourceState $resourceState)
  {
    $this->resourceState = $resourceState;
  }
  
  public function getResourceState()
  {
    return $this->resourceState;
  }
  
  public function setScopeSpecs($scopeSpecs)
  {
    $this->scopeSpecs = $scopeSpecs;
  }
  
  public function getScopeSpecs()
  {
    return $this->scopeSpecs;
  }
  
  public function setScopeStates($scopeStates)
  {
    $this->scopeStates = $scopeStates;
  }
  
  public function getScopeStates()
  {
    return $this->scopeStates;
  }
  
  public function setSpec(CommonFeatureSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
  
  public function setState(CommonFeatureState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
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


class_alias(Feature::class, 'Google_Service_GKEHub_Feature');
