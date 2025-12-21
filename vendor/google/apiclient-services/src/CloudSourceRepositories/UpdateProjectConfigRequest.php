<?php


namespace Google\Service\CloudSourceRepositories;

class UpdateProjectConfigRequest extends \Google\Model
{
  protected $projectConfigType = ProjectConfig::class;
  protected $projectConfigDataType = '';
  
  public $updateMask;

  
  public function setProjectConfig(ProjectConfig $projectConfig)
  {
    $this->projectConfig = $projectConfig;
  }
  
  public function getProjectConfig()
  {
    return $this->projectConfig;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateProjectConfigRequest::class, 'Google_Service_CloudSourceRepositories_UpdateProjectConfigRequest');
