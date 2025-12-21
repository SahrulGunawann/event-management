<?php


namespace Google\Service\WorkspaceEvents;

class StringList extends \Google\Collection
{
  protected $collection_key = 'list';
  
  public $list;

  
  public function setList($list)
  {
    $this->list = $list;
  }
  
  public function getList()
  {
    return $this->list;
  }
}


class_alias(StringList::class, 'Google_Service_WorkspaceEvents_StringList');
