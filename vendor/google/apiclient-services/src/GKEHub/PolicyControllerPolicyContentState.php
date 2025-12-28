<?php


namespace Google\Service\GKEHub;

class PolicyControllerPolicyContentState extends \Google\Model
{
  protected $bundleStatesType = PolicyControllerOnClusterState::class;
  protected $bundleStatesDataType = 'map';
  protected $referentialSyncConfigStateType = PolicyControllerOnClusterState::class;
  protected $referentialSyncConfigStateDataType = '';
  protected $templateLibraryStateType = PolicyControllerOnClusterState::class;
  protected $templateLibraryStateDataType = '';

  
  public function setBundleStates($bundleStates)
  {
    $this->bundleStates = $bundleStates;
  }
  
  public function getBundleStates()
  {
    return $this->bundleStates;
  }
  
  public function setReferentialSyncConfigState(PolicyControllerOnClusterState $referentialSyncConfigState)
  {
    $this->referentialSyncConfigState = $referentialSyncConfigState;
  }
  
  public function getReferentialSyncConfigState()
  {
    return $this->referentialSyncConfigState;
  }
  
  public function setTemplateLibraryState(PolicyControllerOnClusterState $templateLibraryState)
  {
    $this->templateLibraryState = $templateLibraryState;
  }
  
  public function getTemplateLibraryState()
  {
    return $this->templateLibraryState;
  }
}


class_alias(PolicyControllerPolicyContentState::class, 'Google_Service_GKEHub_PolicyControllerPolicyContentState');
