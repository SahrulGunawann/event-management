<?php


namespace Google\Service\DoubleClickBidManager;

class Options extends \Google\Model
{
  
  public $includeOnlyTargetedUserLists;

  
  public function setIncludeOnlyTargetedUserLists($includeOnlyTargetedUserLists)
  {
    $this->includeOnlyTargetedUserLists = $includeOnlyTargetedUserLists;
  }
  
  public function getIncludeOnlyTargetedUserLists()
  {
    return $this->includeOnlyTargetedUserLists;
  }
}


class_alias(Options::class, 'Google_Service_DoubleClickBidManager_Options');
