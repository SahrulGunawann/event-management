<?php


namespace Google\Service\CloudDeploy;

class RenderMetadata extends \Google\Model
{
  protected $cloudRunType = CloudRunRenderMetadata::class;
  protected $cloudRunDataType = '';
  protected $customType = CustomMetadata::class;
  protected $customDataType = '';

  
  public function setCloudRun(CloudRunRenderMetadata $cloudRun)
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
}


class_alias(RenderMetadata::class, 'Google_Service_CloudDeploy_RenderMetadata');
