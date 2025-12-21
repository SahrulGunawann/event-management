<?php


namespace Google\Service\ContainerAnalysis;

class RepoId extends \Google\Model
{
  protected $projectRepoIdType = ProjectRepoId::class;
  protected $projectRepoIdDataType = '';
  
  public $uid;

  
  public function setProjectRepoId(ProjectRepoId $projectRepoId)
  {
    $this->projectRepoId = $projectRepoId;
  }
  
  public function getProjectRepoId()
  {
    return $this->projectRepoId;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(RepoId::class, 'Google_Service_ContainerAnalysis_RepoId');
