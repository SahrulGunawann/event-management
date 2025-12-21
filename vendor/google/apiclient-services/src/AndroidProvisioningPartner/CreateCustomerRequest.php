<?php


namespace Google\Service\AndroidProvisioningPartner;

class CreateCustomerRequest extends \Google\Model
{
  protected $customerType = Company::class;
  protected $customerDataType = '';

  
  public function setCustomer(Company $customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
}


class_alias(CreateCustomerRequest::class, 'Google_Service_AndroidProvisioningPartner_CreateCustomerRequest');
