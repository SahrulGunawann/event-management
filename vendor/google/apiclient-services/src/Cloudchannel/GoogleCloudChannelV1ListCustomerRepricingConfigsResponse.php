<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListCustomerRepricingConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'customerRepricingConfigs';
  protected $customerRepricingConfigsType = GoogleCloudChannelV1CustomerRepricingConfig::class;
  protected $customerRepricingConfigsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomerRepricingConfigs($customerRepricingConfigs)
  {
    $this->customerRepricingConfigs = $customerRepricingConfigs;
  }
  
  public function getCustomerRepricingConfigs()
  {
    return $this->customerRepricingConfigs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudChannelV1ListCustomerRepricingConfigsResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListCustomerRepricingConfigsResponse');
