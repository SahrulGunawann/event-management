<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ListServingConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'servingConfigs';
  
  public $nextPageToken;
  protected $servingConfigsType = GoogleCloudRetailV2ServingConfig::class;
  protected $servingConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServingConfigs($servingConfigs)
  {
    $this->servingConfigs = $servingConfigs;
  }
  
  public function getServingConfigs()
  {
    return $this->servingConfigs;
  }
}


class_alias(GoogleCloudRetailV2ListServingConfigsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ListServingConfigsResponse');
