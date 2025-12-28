<?php


namespace Google\Service\ToolResults;

class InAppPurchasesFound extends \Google\Model
{
  
  public $inAppPurchasesFlowsExplored;
  
  public $inAppPurchasesFlowsStarted;

  
  public function setInAppPurchasesFlowsExplored($inAppPurchasesFlowsExplored)
  {
    $this->inAppPurchasesFlowsExplored = $inAppPurchasesFlowsExplored;
  }
  
  public function getInAppPurchasesFlowsExplored()
  {
    return $this->inAppPurchasesFlowsExplored;
  }
  
  public function setInAppPurchasesFlowsStarted($inAppPurchasesFlowsStarted)
  {
    $this->inAppPurchasesFlowsStarted = $inAppPurchasesFlowsStarted;
  }
  
  public function getInAppPurchasesFlowsStarted()
  {
    return $this->inAppPurchasesFlowsStarted;
  }
}


class_alias(InAppPurchasesFound::class, 'Google_Service_ToolResults_InAppPurchasesFound');
