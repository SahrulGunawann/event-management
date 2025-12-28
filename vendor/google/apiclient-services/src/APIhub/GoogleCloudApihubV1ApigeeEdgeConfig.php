<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApigeeEdgeConfig extends \Google\Model
{
  protected $environmentFilterType = GoogleCloudApihubV1EnvironmentFilter::class;
  protected $environmentFilterDataType = '';

  
  public function setEnvironmentFilter(GoogleCloudApihubV1EnvironmentFilter $environmentFilter)
  {
    $this->environmentFilter = $environmentFilter;
  }
  
  public function getEnvironmentFilter()
  {
    return $this->environmentFilter;
  }
}


class_alias(GoogleCloudApihubV1ApigeeEdgeConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApigeeEdgeConfig');
