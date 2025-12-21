<?php


namespace Google\Service\Connectors;

class ExtractionRules extends \Google\Collection
{
  protected $collection_key = 'extractionRule';
  protected $extractionRuleType = ExtractionRule::class;
  protected $extractionRuleDataType = 'array';

  
  public function setExtractionRule($extractionRule)
  {
    $this->extractionRule = $extractionRule;
  }
  
  public function getExtractionRule()
  {
    return $this->extractionRule;
  }
}


class_alias(ExtractionRules::class, 'Google_Service_Connectors_ExtractionRules');
