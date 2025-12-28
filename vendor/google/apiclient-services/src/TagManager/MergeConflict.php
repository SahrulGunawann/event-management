<?php


namespace Google\Service\TagManager;

class MergeConflict extends \Google\Model
{
  protected $entityInBaseVersionType = Entity::class;
  protected $entityInBaseVersionDataType = '';
  protected $entityInWorkspaceType = Entity::class;
  protected $entityInWorkspaceDataType = '';

  
  public function setEntityInBaseVersion(Entity $entityInBaseVersion)
  {
    $this->entityInBaseVersion = $entityInBaseVersion;
  }
  
  public function getEntityInBaseVersion()
  {
    return $this->entityInBaseVersion;
  }
  
  public function setEntityInWorkspace(Entity $entityInWorkspace)
  {
    $this->entityInWorkspace = $entityInWorkspace;
  }
  
  public function getEntityInWorkspace()
  {
    return $this->entityInWorkspace;
  }
}


class_alias(MergeConflict::class, 'Google_Service_TagManager_MergeConflict');
