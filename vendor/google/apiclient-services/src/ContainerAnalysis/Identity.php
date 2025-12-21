<?php


namespace Google\Service\ContainerAnalysis;

class Identity extends \Google\Model
{
  
  public $revision;
  
  public $updateId;

  
  public function setRevision($revision)
  {
    $this->revision = $revision;
  }
  
  public function getRevision()
  {
    return $this->revision;
  }
  
  public function setUpdateId($updateId)
  {
    $this->updateId = $updateId;
  }
  
  public function getUpdateId()
  {
    return $this->updateId;
  }
}


class_alias(Identity::class, 'Google_Service_ContainerAnalysis_Identity');
