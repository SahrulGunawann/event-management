<?php


namespace Google\Service\Localservices;

class GoogleAdsHomeservicesLocalservicesV1MessageLead extends \Google\Model
{
  
  public $consumerPhoneNumber;
  
  public $customerName;
  
  public $jobType;
  
  public $postalCode;

  
  public function setConsumerPhoneNumber($consumerPhoneNumber)
  {
    $this->consumerPhoneNumber = $consumerPhoneNumber;
  }
  
  public function getConsumerPhoneNumber()
  {
    return $this->consumerPhoneNumber;
  }
  
  public function setCustomerName($customerName)
  {
    $this->customerName = $customerName;
  }
  
  public function getCustomerName()
  {
    return $this->customerName;
  }
  
  public function setJobType($jobType)
  {
    $this->jobType = $jobType;
  }
  
  public function getJobType()
  {
    return $this->jobType;
  }
  
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;
  }
  
  public function getPostalCode()
  {
    return $this->postalCode;
  }
}


class_alias(GoogleAdsHomeservicesLocalservicesV1MessageLead::class, 'Google_Service_Localservices_GoogleAdsHomeservicesLocalservicesV1MessageLead');
