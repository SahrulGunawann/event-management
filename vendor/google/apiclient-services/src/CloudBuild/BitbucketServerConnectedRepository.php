<?php


namespace Google\Service\CloudBuild;

class BitbucketServerConnectedRepository extends \Google\Model
{
  
  public $parent;
  protected $repoType = BitbucketServerRepositoryId::class;
  protected $repoDataType = '';
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRepo(BitbucketServerRepositoryId $repo)
  {
    $this->repo = $repo;
  }
  
  public function getRepo()
  {
    return $this->repo;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(BitbucketServerConnectedRepository::class, 'Google_Service_CloudBuild_BitbucketServerConnectedRepository');
