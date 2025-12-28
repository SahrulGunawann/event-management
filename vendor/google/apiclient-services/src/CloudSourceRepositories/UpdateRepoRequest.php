<?php


namespace Google\Service\CloudSourceRepositories;

class UpdateRepoRequest extends \Google\Model
{
  protected $repoType = Repo::class;
  protected $repoDataType = '';
  
  public $updateMask;

  
  public function setRepo(Repo $repo)
  {
    $this->repo = $repo;
  }
  
  public function getRepo()
  {
    return $this->repo;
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


class_alias(UpdateRepoRequest::class, 'Google_Service_CloudSourceRepositories_UpdateRepoRequest');
