<?php


namespace Google\Service\TagManager;

class ProposedChange extends \Google\Collection
{
  protected $collection_key = 'changes';
  protected $changesType = Entity::class;
  protected $changesDataType = 'array';

  
  public function setChanges($changes)
  {
    $this->changes = $changes;
  }
  
  public function getChanges()
  {
    return $this->changes;
  }
}


class_alias(ProposedChange::class, 'Google_Service_TagManager_ProposedChange');
