<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityRuleSetExpectation extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityRuleSetExpectation::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityRuleSetExpectation');
