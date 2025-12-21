<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AssetStatus extends \Google\Model
{
  
  public $activeAssets;
  
  public $securityPolicyApplyingAssets;
  
  public $updateTime;

  
  public function setActiveAssets($activeAssets)
  {
    $this->activeAssets = $activeAssets;
  }
  
  public function getActiveAssets()
  {
    return $this->activeAssets;
  }
  
  public function setSecurityPolicyApplyingAssets($securityPolicyApplyingAssets)
  {
    $this->securityPolicyApplyingAssets = $securityPolicyApplyingAssets;
  }
  
  public function getSecurityPolicyApplyingAssets()
  {
    return $this->securityPolicyApplyingAssets;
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


class_alias(GoogleCloudDataplexV1AssetStatus::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AssetStatus');
