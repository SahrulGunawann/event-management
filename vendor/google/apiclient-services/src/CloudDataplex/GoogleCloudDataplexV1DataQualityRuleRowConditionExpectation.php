<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityRuleRowConditionExpectation extends \Google\Model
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


class_alias(GoogleCloudDataplexV1DataQualityRuleRowConditionExpectation::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRuleRowConditionExpectation');
