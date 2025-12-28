<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApigeeOPDKConfig extends \Google\Model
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


class_alias(GoogleCloudApihubV1ApigeeOPDKConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApigeeOPDKConfig');
