<?php


namespace Google\Service\Clouderrorreporting;

class SourceReference extends \Google\Model
{
  
  public $repository;
  
  public $revisionId;

  
  public function setRepository($repository)
  {
    $this->repository = $repository;
  }
  
  public function getRepository()
  {
    return $this->repository;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
}


class_alias(SourceReference::class, 'Google_Service_Clouderrorreporting_SourceReference');
