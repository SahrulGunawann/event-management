<?php


namespace Google\Service\Compute;

class ShareSettingsProjectConfig extends \Google\Model
{
  
  public $projectId;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(ShareSettingsProjectConfig::class, 'Google_Service_Compute_ShareSettingsProjectConfig');
