<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1Constraints extends \Google\Model
{
  protected $customerConstraintsType = GoogleCloudChannelV1CustomerConstraints::class;
  protected $customerConstraintsDataType = '';

  
  public function setCustomerConstraints(GoogleCloudChannelV1CustomerConstraints $customerConstraints)
  {
    $this->customerConstraints = $customerConstraints;
  }
  
  public function getCustomerConstraints()
  {
    return $this->customerConstraints;
  }
}


class_alias(GoogleCloudChannelV1Constraints::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1Constraints');
