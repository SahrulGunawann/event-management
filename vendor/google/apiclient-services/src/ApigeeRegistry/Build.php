<?php


namespace Google\Service\ApigeeRegistry;

class Build extends \Google\Model
{
  
  public $commitId;
  
  public $commitTime;
  
  public $repo;

  
  public function setCommitId($commitId)
  {
    $this->commitId = $commitId;
  }
  
  public function getCommitId()
  {
    return $this->commitId;
  }
  
  public function setCommitTime($commitTime)
  {
    $this->commitTime = $commitTime;
  }
  
  public function getCommitTime()
  {
    return $this->commitTime;
  }
  
  public function setRepo($repo)
  {
    $this->repo = $repo;
  }
  
  public function getRepo()
  {
    return $this->repo;
  }
}


class_alias(Build::class, 'Google_Service_ApigeeRegistry_Build');
