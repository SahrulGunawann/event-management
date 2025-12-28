<?php


namespace Google\Service\CloudResourceManager;

class CloudresourcemanagerGoogleCloudResourcemanagerV2alpha1FolderOperation extends \Google\Model
{
  
  public const OPERATION_TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_CREATE = 'CREATE';
  
  public const OPERATION_TYPE_MOVE = 'MOVE';
  
  public $destinationParent;
  
  public $displayName;
  
  public $operationType;
  
  public $sourceParent;

  
  public function setDestinationParent($destinationParent)
  {
    $this->destinationParent = $destinationParent;
  }
  
  public function getDestinationParent()
  {
    return $this->destinationParent;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setSourceParent($sourceParent)
  {
    $this->sourceParent = $sourceParent;
  }
  
  public function getSourceParent()
  {
    return $this->sourceParent;
  }
}


class_alias(CloudresourcemanagerGoogleCloudResourcemanagerV2alpha1FolderOperation::class, 'Google_Service_CloudResourceManager_CloudresourcemanagerGoogleCloudResourcemanagerV2alpha1FolderOperation');
