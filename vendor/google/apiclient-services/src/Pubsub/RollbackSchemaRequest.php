<?php


namespace Google\Service\Pubsub;

class RollbackSchemaRequest extends \Google\Model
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


class_alias(RollbackSchemaRequest::class, 'Google_Service_Pubsub_RollbackSchemaRequest');
