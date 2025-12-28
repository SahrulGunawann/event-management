<?php


namespace Google\Service\AIPlatformNotebooks;

class RollbackInstanceRequest extends \Google\Model
{
  
  public $revisionId;
  
  public $targetSnapshot;

  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setTargetSnapshot($targetSnapshot)
  {
    $this->targetSnapshot = $targetSnapshot;
  }
  
  public function getTargetSnapshot()
  {
    return $this->targetSnapshot;
  }
}


class_alias(RollbackInstanceRequest::class, 'Google_Service_AIPlatformNotebooks_RollbackInstanceRequest');
