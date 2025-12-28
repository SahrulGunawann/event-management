<?php


namespace Google\Service\DisplayVideo;

class AlgorithmRules extends \Google\Model
{
  
  public $attributionModelId;
  protected $impressionSignalRulesetType = AlgorithmRulesRuleset::class;
  protected $impressionSignalRulesetDataType = '';
  protected $postImpressionSignalRulesetType = AlgorithmRulesRuleset::class;
  protected $postImpressionSignalRulesetDataType = '';

  
  public function setAttributionModelId($attributionModelId)
  {
    $this->attributionModelId = $attributionModelId;
  }
  
  public function getAttributionModelId()
  {
    return $this->attributionModelId;
  }
  
  public function setImpressionSignalRuleset(AlgorithmRulesRuleset $impressionSignalRuleset)
  {
    $this->impressionSignalRuleset = $impressionSignalRuleset;
  }
  
  public function getImpressionSignalRuleset()
  {
    return $this->impressionSignalRuleset;
  }
  
  public function setPostImpressionSignalRuleset(AlgorithmRulesRuleset $postImpressionSignalRuleset)
  {
    $this->postImpressionSignalRuleset = $postImpressionSignalRuleset;
  }
  
  public function getPostImpressionSignalRuleset()
  {
    return $this->postImpressionSignalRuleset;
  }
}


class_alias(AlgorithmRules::class, 'Google_Service_DisplayVideo_AlgorithmRules');
