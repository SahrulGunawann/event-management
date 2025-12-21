<?php


namespace Google\Service\Docs;

class TabsCriteria extends \Google\Collection
{
  protected $collection_key = 'tabIds';
  
  public $tabIds;

  
  public function setTabIds($tabIds)
  {
    $this->tabIds = $tabIds;
  }
  
  public function getTabIds()
  {
    return $this->tabIds;
  }
}


class_alias(TabsCriteria::class, 'Google_Service_Docs_TabsCriteria');
