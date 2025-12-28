<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1PhraseMatchRuleConfig extends \Google\Model
{
  protected $exactMatchConfigType = GoogleCloudContactcenterinsightsV1ExactMatchConfig::class;
  protected $exactMatchConfigDataType = '';
  protected $regexMatchConfigType = GoogleCloudContactcenterinsightsV1RegexMatchConfig::class;
  protected $regexMatchConfigDataType = '';

  
  public function setExactMatchConfig(GoogleCloudContactcenterinsightsV1ExactMatchConfig $exactMatchConfig)
  {
    $this->exactMatchConfig = $exactMatchConfig;
  }
  
  public function getExactMatchConfig()
  {
    return $this->exactMatchConfig;
  }
  
  public function setRegexMatchConfig(GoogleCloudContactcenterinsightsV1RegexMatchConfig $regexMatchConfig)
  {
    $this->regexMatchConfig = $regexMatchConfig;
  }
  
  public function getRegexMatchConfig()
  {
    return $this->regexMatchConfig;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1PhraseMatchRuleConfig::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1PhraseMatchRuleConfig');
