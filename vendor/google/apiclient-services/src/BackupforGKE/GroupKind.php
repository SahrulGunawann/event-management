<?php


namespace Google\Service\BackupforGKE;

class GroupKind extends \Google\Model
{
  
  public $resourceGroup;
  
  public $resourceKind;

  
  public function setResourceGroup($resourceGroup)
  {
    $this->resourceGroup = $resourceGroup;
  }
  
  public function getResourceGroup()
  {
    return $this->resourceGroup;
  }
  
  public function setResourceKind($resourceKind)
  {
    $this->resourceKind = $resourceKind;
  }
  
  public function getResourceKind()
  {
    return $this->resourceKind;
  }
}


class_alias(GroupKind::class, 'Google_Service_BackupforGKE_GroupKind');
