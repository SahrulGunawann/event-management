<?php


namespace Google\Service\ToolResults;

class NonSdkApiInsight extends \Google\Collection
{
  protected $collection_key = 'exampleTraceMessages';
  
  public $exampleTraceMessages;
  
  public $matcherId;
  protected $pendingGoogleUpdateInsightType = PendingGoogleUpdateInsight::class;
  protected $pendingGoogleUpdateInsightDataType = '';
  protected $upgradeInsightType = UpgradeInsight::class;
  protected $upgradeInsightDataType = '';

  
  public function setExampleTraceMessages($exampleTraceMessages)
  {
    $this->exampleTraceMessages = $exampleTraceMessages;
  }
  
  public function getExampleTraceMessages()
  {
    return $this->exampleTraceMessages;
  }
  
  public function setMatcherId($matcherId)
  {
    $this->matcherId = $matcherId;
  }
  
  public function getMatcherId()
  {
    return $this->matcherId;
  }
  
  public function setPendingGoogleUpdateInsight(PendingGoogleUpdateInsight $pendingGoogleUpdateInsight)
  {
    $this->pendingGoogleUpdateInsight = $pendingGoogleUpdateInsight;
  }
  
  public function getPendingGoogleUpdateInsight()
  {
    return $this->pendingGoogleUpdateInsight;
  }
  
  public function setUpgradeInsight(UpgradeInsight $upgradeInsight)
  {
    $this->upgradeInsight = $upgradeInsight;
  }
  
  public function getUpgradeInsight()
  {
    return $this->upgradeInsight;
  }
}


class_alias(NonSdkApiInsight::class, 'Google_Service_ToolResults_NonSdkApiInsight');
