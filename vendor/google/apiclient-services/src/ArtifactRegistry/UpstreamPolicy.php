<?php


namespace Google\Service\ArtifactRegistry;

class UpstreamPolicy extends \Google\Model
{
  
  public $id;
  
  public $priority;
  
  public $repository;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
}


class_alias(UpstreamPolicy::class, 'Google_Service_ArtifactRegistry_UpstreamPolicy');
