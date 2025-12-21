<?php


namespace Google\Service\CloudDeploy;

class Metadata extends \Google\Model
{
  protected $automationType = AutomationRolloutMetadata::class;
  protected $automationDataType = '';
  protected $cloudRunType = CloudRunMetadata::class;
  protected $cloudRunDataType = '';
  protected $customType = CustomMetadata::class;
  protected $customDataType = '';

  
  public function setAutomation(AutomationRolloutMetadata $automation)
  {
    $this->automation = $automation;
  }
  
  public function getAutomation()
  {
    return $this->automation;
  }
  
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
}


class_alias(Metadata::class, 'Google_Service_CloudDeploy_Metadata');
