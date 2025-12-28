<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityRuleRegexExpectation extends \Google\Model
{
  
  public $regex;

  
  public function setRegex($regex)
  {
    $this->regex = $regex;
  }
  
  public function getRegex()
  {
    return $this->regex;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityRuleRegexExpectation::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRuleRegexExpectation');
