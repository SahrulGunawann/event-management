<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedOrganizationInfo extends \Google\Model
{
  protected $consumerInfoType = AppsDynamiteSharedOrganizationInfoConsumerInfo::class;
  protected $consumerInfoDataType = '';
  protected $customerInfoType = AppsDynamiteSharedOrganizationInfoCustomerInfo::class;
  protected $customerInfoDataType = '';

  
  public function setConsumerInfo(AppsDynamiteSharedOrganizationInfoConsumerInfo $consumerInfo)
  {
    $this->consumerInfo = $consumerInfo;
  }
  
  public function getConsumerInfo()
  {
    return $this->consumerInfo;
  }
  
  public function setCustomerInfo(AppsDynamiteSharedOrganizationInfoCustomerInfo $customerInfo)
  {
    $this->customerInfo = $customerInfo;
  }
  
  public function getCustomerInfo()
  {
    return $this->customerInfo;
  }
}


class_alias(AppsDynamiteSharedOrganizationInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedOrganizationInfo');
