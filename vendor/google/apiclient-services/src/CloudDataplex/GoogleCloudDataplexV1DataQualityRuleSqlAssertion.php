<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityRuleSqlAssertion extends \Google\Model
{
  
  public $sqlStatement;

  
  public function setSqlStatement($sqlStatement)
  {
    $this->sqlStatement = $sqlStatement;
  }
  
  public function getSqlStatement()
  {
    return $this->sqlStatement;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityRuleSqlAssertion::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRuleSqlAssertion');
