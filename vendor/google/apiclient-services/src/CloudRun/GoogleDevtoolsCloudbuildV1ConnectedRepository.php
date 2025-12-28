<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1ConnectedRepository extends \Google\Model
{
  
  public $dir;
  
  public $repository;
  
  public $revision;

  
  public function setDir($dir)
  {
    $this->dir = $dir;
  }
  
  public function getDir()
  {
    return $this->dir;
  }
  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1ConnectedRepository::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1ConnectedRepository');
