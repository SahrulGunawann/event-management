<?php


namespace Google\Service\CloudDeploy;

class ReleaseCondition extends \Google\Model
{
  protected $dockerVersionSupportedConditionType = ToolVersionSupportedCondition::class;
  protected $dockerVersionSupportedConditionDataType = '';
  protected $helmVersionSupportedConditionType = ToolVersionSupportedCondition::class;
  protected $helmVersionSupportedConditionDataType = '';
  protected $kptVersionSupportedConditionType = ToolVersionSupportedCondition::class;
  protected $kptVersionSupportedConditionDataType = '';
  protected $kubectlVersionSupportedConditionType = ToolVersionSupportedCondition::class;
  protected $kubectlVersionSupportedConditionDataType = '';
  protected $kustomizeVersionSupportedConditionType = ToolVersionSupportedCondition::class;
  protected $kustomizeVersionSupportedConditionDataType = '';
  protected $releaseReadyConditionType = ReleaseReadyCondition::class;
  protected $releaseReadyConditionDataType = '';
  protected $skaffoldSupportedConditionType = SkaffoldSupportedCondition::class;
  protected $skaffoldSupportedConditionDataType = '';
  protected $skaffoldVersionSupportedConditionType = ToolVersionSupportedCondition::class;
  protected $skaffoldVersionSupportedConditionDataType = '';

  
  public function setDockerVersionSupportedCondition(ToolVersionSupportedCondition $dockerVersionSupportedCondition)
  {
    $this->dockerVersionSupportedCondition = $dockerVersionSupportedCondition;
  }
  
  public function getDockerVersionSupportedCondition()
  {
    return $this->dockerVersionSupportedCondition;
  }
  
  public function setHelmVersionSupportedCondition(ToolVersionSupportedCondition $helmVersionSupportedCondition)
  {
    $this->helmVersionSupportedCondition = $helmVersionSupportedCondition;
  }
  
  public function getHelmVersionSupportedCondition()
  {
    return $this->helmVersionSupportedCondition;
  }
  
  public function setKptVersionSupportedCondition(ToolVersionSupportedCondition $kptVersionSupportedCondition)
  {
    $this->kptVersionSupportedCondition = $kptVersionSupportedCondition;
  }
  
  public function getKptVersionSupportedCondition()
  {
    return $this->kptVersionSupportedCondition;
  }
  
  public function setKubectlVersionSupportedCondition(ToolVersionSupportedCondition $kubectlVersionSupportedCondition)
  {
    $this->kubectlVersionSupportedCondition = $kubectlVersionSupportedCondition;
  }
  
  public function getKubectlVersionSupportedCondition()
  {
    return $this->kubectlVersionSupportedCondition;
  }
  
  public function setKustomizeVersionSupportedCondition(ToolVersionSupportedCondition $kustomizeVersionSupportedCondition)
  {
    $this->kustomizeVersionSupportedCondition = $kustomizeVersionSupportedCondition;
  }
  
  public function getKustomizeVersionSupportedCondition()
  {
    return $this->kustomizeVersionSupportedCondition;
  }
  
  public function setReleaseReadyCondition(ReleaseReadyCondition $releaseReadyCondition)
  {
    $this->releaseReadyCondition = $releaseReadyCondition;
  }
  
  public function getReleaseReadyCondition()
  {
    return $this->releaseReadyCondition;
  }
  
  public function setSkaffoldSupportedCondition(SkaffoldSupportedCondition $skaffoldSupportedCondition)
  {
    $this->skaffoldSupportedCondition = $skaffoldSupportedCondition;
  }
  
  public function getSkaffoldSupportedCondition()
  {
    return $this->skaffoldSupportedCondition;
  }
  
  public function setSkaffoldVersionSupportedCondition(ToolVersionSupportedCondition $skaffoldVersionSupportedCondition)
  {
    $this->skaffoldVersionSupportedCondition = $skaffoldVersionSupportedCondition;
  }
  
  public function getSkaffoldVersionSupportedCondition()
  {
    return $this->skaffoldVersionSupportedCondition;
  }
}


class_alias(ReleaseCondition::class, 'Google_Service_CloudDeploy_ReleaseCondition');
