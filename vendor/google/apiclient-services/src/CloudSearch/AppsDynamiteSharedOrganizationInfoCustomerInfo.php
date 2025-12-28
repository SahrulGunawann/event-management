<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedOrganizationInfoCustomerInfo extends \Google\Model
{
  protected $customerIdType = CustomerId::class;
  protected $customerIdDataType = '';

  
  public function setCustomerId(CustomerId $customerId)
  {
    $this->customerId = $customerId;
  }
  
  public function getCustomerId()
  {
    return $this->customerId;
  }
}


class_alias(AppsDynamiteSharedOrganizationInfoCustomerInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedOrganizationInfoCustomerInfo');
