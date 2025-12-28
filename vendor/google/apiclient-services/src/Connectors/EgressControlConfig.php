<?php


namespace Google\Service\Connectors;

class EgressControlConfig extends \Google\Model
{
  
  public $backends;
  protected $extractionRulesType = ExtractionRules::class;
  protected $extractionRulesDataType = '';

  
  public function setBackends($backends)
  {
    $this->backends = $backends;
  }
  
  public function getBackends()
  {
    return $this->backends;
  }
  
  public function setExtractionRules(ExtractionRules $extractionRules)
  {
    $this->extractionRules = $extractionRules;
  }
  
  public function getExtractionRules()
  {
    return $this->extractionRules;
  }
}


class_alias(EgressControlConfig::class, 'Google_Service_Connectors_EgressControlConfig');
