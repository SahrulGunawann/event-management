<?php


namespace Google\Service\CloudSearch;

class SourceConfig extends \Google\Model
{
  protected $crowdingConfigType = SourceCrowdingConfig::class;
  protected $crowdingConfigDataType = '';
  protected $scoringConfigType = SourceScoringConfig::class;
  protected $scoringConfigDataType = '';
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setCrowdingConfig(SourceCrowdingConfig $crowdingConfig)
  {
    $this->crowdingConfig = $crowdingConfig;
  }
  
  public function getCrowdingConfig()
  {
    return $this->crowdingConfig;
  }
  
  public function setScoringConfig(SourceScoringConfig $scoringConfig)
  {
    $this->scoringConfig = $scoringConfig;
  }
  
  public function getScoringConfig()
  {
    return $this->scoringConfig;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(SourceConfig::class, 'Google_Service_CloudSearch_SourceConfig');
