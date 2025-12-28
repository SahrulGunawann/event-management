<?php


namespace Google\Service\CloudDeploy;

class SkaffoldGitSource extends \Google\Model
{
  
  public $path;
  
  public $ref;
  
  public $repo;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setRef($ref)
  {
    $this->ref = $ref;
  }
  
  public function getRef()
  {
    return $this->ref;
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


class_alias(SkaffoldGitSource::class, 'Google_Service_CloudDeploy_SkaffoldGitSource');
