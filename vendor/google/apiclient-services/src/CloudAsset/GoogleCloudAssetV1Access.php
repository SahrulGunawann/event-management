<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1Access extends \Google\Model
{
  protected $analysisStateType = IamPolicyAnalysisState::class;
  protected $analysisStateDataType = '';
  
  public $permission;
  
  public $role;

  
  public function setAnalysisState(IamPolicyAnalysisState $analysisState)
  {
    $this->analysisState = $analysisState;
  }
  
  public function getAnalysisState()
  {
    return $this->analysisState;
  }
  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(GoogleCloudAssetV1Access::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1Access');
