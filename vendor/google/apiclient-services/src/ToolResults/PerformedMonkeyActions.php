<?php


namespace Google\Service\ToolResults;

class PerformedMonkeyActions extends \Google\Model
{
  
  public $totalActions;

  
  public function setTotalActions($totalActions)
  {
    $this->totalActions = $totalActions;
  }
  
  public function getTotalActions()
  {
    return $this->totalActions;
  }
}


class_alias(PerformedMonkeyActions::class, 'Google_Service_ToolResults_PerformedMonkeyActions');
