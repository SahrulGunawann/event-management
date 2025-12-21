<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityRuleTableConditionExpectation extends \Google\Model
{
  
  public $sqlExpression;

  
  public function setSqlExpression($sqlExpression)
  {
    $this->sqlExpression = $sqlExpression;
  }
  
  public function getSqlExpression()
  {
    return $this->sqlExpression;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityRuleTableConditionExpectation::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRuleTableConditionExpectation');
