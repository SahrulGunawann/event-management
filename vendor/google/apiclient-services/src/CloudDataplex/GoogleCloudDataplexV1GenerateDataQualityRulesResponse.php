<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1GenerateDataQualityRulesResponse extends \Google\Collection
{
  protected $collection_key = 'rule';
  protected $ruleType = GoogleCloudDataplexV1DataQualityRule::class;
  protected $ruleDataType = 'array';

  
  public function setRule($rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(GoogleCloudDataplexV1GenerateDataQualityRulesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1GenerateDataQualityRulesResponse');
