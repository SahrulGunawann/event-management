<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApigeeXHybridConfig extends \Google\Model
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


class_alias(GoogleCloudApihubV1ApigeeXHybridConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApigeeXHybridConfig');
