<?php


namespace Google\Service\ApigeeRegistry;

class RollbackApiSpecRequest extends \Google\Model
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


class_alias(RollbackApiSpecRequest::class, 'Google_Service_ApigeeRegistry_RollbackApiSpecRequest');
