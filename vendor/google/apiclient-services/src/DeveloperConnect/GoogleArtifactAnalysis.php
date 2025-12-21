<?php


namespace Google\Service\DeveloperConnect;

class GoogleArtifactAnalysis extends \Google\Model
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


class_alias(GoogleArtifactAnalysis::class, 'Google_Service_DeveloperConnect_GoogleArtifactAnalysis');
