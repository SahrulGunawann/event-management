<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1PhraseMatchRule extends \Google\Model
{
  protected $configType = GoogleCloudContactcenterinsightsV1PhraseMatchRuleConfig::class;
  protected $configDataType = '';
  
  public $negated;
  
  public $query;

  
  public function setConfig(GoogleCloudContactcenterinsightsV1PhraseMatchRuleConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setNegated($negated)
  {
    $this->negated = $negated;
  }
  
  public function getNegated()
  {
    return $this->negated;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1PhraseMatchRule::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1PhraseMatchRule');
