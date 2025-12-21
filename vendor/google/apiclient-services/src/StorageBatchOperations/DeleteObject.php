<?php


namespace Google\Service\StorageBatchOperations;

class DeleteObject extends \Google\Model
{
  
  public $permanentObjectDeletionEnabled;

  
  public function setPermanentObjectDeletionEnabled($permanentObjectDeletionEnabled)
  {
    $this->permanentObjectDeletionEnabled = $permanentObjectDeletionEnabled;
  }
  
  public function getPermanentObjectDeletionEnabled()
  {
    return $this->permanentObjectDeletionEnabled;
  }
}


class_alias(DeleteObject::class, 'Google_Service_StorageBatchOperations_DeleteObject');
