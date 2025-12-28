<?php


namespace Google\Service\Config;

class GitSource extends \Google\Model
{
  
  public $directory;
  
  public $ref;
  
  public $repo;

  
  public function setDirectory($directory)
  {
    $this->directory = $directory;
  }
  
  public function getDirectory()
  {
    return $this->directory;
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


class_alias(GitSource::class, 'Google_Service_Config_GitSource');
