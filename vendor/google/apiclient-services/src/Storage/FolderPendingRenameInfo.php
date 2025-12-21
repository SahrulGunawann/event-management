<?php


namespace Google\Service\Storage;

class FolderPendingRenameInfo extends \Google\Model
{
  
  public $operationId;

  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
}


class_alias(FolderPendingRenameInfo::class, 'Google_Service_Storage_FolderPendingRenameInfo');
