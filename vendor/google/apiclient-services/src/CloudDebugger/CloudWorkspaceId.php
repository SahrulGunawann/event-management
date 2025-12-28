<?php


namespace Google\Service\CloudDebugger;

class CloudWorkspaceId extends \Google\Model
{
  
  public $name;
  protected $repoIdType = RepoId::class;
  protected $repoIdDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRepoId(RepoId $repoId)
  {
    $this->repoId = $repoId;
  }
  
  public function getRepoId()
  {
    return $this->repoId;
  }
}


class_alias(CloudWorkspaceId::class, 'Google_Service_CloudDebugger_CloudWorkspaceId');
