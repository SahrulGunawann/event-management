<?php


namespace Google\Service\CloudDebugger;

class ProjectRepoId extends \Google\Model
{
  
  public $projectId;
  
  public $repoName;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setRepoName($repoName)
  {
    $this->repoName = $repoName;
  }
  
  public function getRepoName()
  {
    return $this->repoName;
  }
}


class_alias(ProjectRepoId::class, 'Google_Service_CloudDebugger_ProjectRepoId');
