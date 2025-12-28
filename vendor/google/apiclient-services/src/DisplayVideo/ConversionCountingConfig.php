<?php


namespace Google\Service\DisplayVideo;

class ConversionCountingConfig extends \Google\Collection
{
  protected $collection_key = 'floodlightActivityConfigs';
  protected $floodlightActivityConfigsType = TrackingFloodlightActivityConfig::class;
  protected $floodlightActivityConfigsDataType = 'array';
  
  public $postViewCountPercentageMillis;

  
  public function setFloodlightActivityConfigs($floodlightActivityConfigs)
  {
    $this->floodlightActivityConfigs = $floodlightActivityConfigs;
  }
  
  public function getFloodlightActivityConfigs()
  {
    return $this->floodlightActivityConfigs;
  }
  
  public function setPostViewCountPercentageMillis($postViewCountPercentageMillis)
  {
    $this->postViewCountPercentageMillis = $postViewCountPercentageMillis;
  }
  
  public function getPostViewCountPercentageMillis()
  {
    return $this->postViewCountPercentageMillis;
  }
}


class_alias(ConversionCountingConfig::class, 'Google_Service_DisplayVideo_ConversionCountingConfig');
