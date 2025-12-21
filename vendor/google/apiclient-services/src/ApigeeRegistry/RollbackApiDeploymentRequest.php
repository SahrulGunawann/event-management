<?php


namespace Google\Service\ApigeeRegistry;

class RollbackApiDeploymentRequest extends \Google\Model
{
  
  public $revisionId;

  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
}


class_alias(RollbackApiDeploymentRequest::class, 'Google_Service_ApigeeRegistry_RollbackApiDeploymentRequest');
