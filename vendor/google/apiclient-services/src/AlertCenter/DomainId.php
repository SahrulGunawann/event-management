<?php


namespace Google\Service\AlertCenter;

class DomainId extends \Google\Model
{
  
  public $customerPrimaryDomain;

  
  public function setCustomerPrimaryDomain($customerPrimaryDomain)
  {
    $this->customerPrimaryDomain = $customerPrimaryDomain;
  }
  
  public function getCustomerPrimaryDomain()
  {
    return $this->customerPrimaryDomain;
  }
}


class_alias(DomainId::class, 'Google_Service_AlertCenter_DomainId');
