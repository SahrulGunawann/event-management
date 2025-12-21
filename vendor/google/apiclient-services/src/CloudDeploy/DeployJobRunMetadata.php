<?php


namespace Google\Service\CloudDeploy;

class DeployJobRunMetadata extends \Google\Model
{
  protected $cloudRunType = CloudRunMetadata::class;
  protected $cloudRunDataType = '';
  protected $customType = CustomMetadata::class;
  protected $customDataType = '';
  protected $customTargetType = CustomTargetDeployMetadata::class;
  protected $customTargetDataType = '';

  
  public function setCloudRun(CloudRunMetadata $cloudRun)
  {
    $this->cloudRun = $cloudRun;
  }
  
  public function getCloudRun()
  {
    return $this->cloudRun;
  }
  
  public function setCustom(CustomMetadata $custom)
  {
    $this->custom = $custom;
  }
  
  public function getCustom()
  {
    return $this->custom;
  }
  
  public function setCustomTarget(CustomTargetDeployMetadata $customTarget)
  {
    $this->customTarget = $customTarget;
  }
  
  public function getCustomTarget()
  {
    return $this->customTarget;
  }
}


class_alias(DeployJobRunMetadata::class, 'Google_Service_CloudDeploy_DeployJobRunMetadata');
