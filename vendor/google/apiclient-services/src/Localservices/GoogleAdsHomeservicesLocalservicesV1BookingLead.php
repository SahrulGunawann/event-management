<?php


namespace Google\Service\Localservices;

class GoogleAdsHomeservicesLocalservicesV1BookingLead extends \Google\Model
{
  
  public $bookingAppointmentTimestamp;
  
  public $consumerEmail;
  
  public $consumerPhoneNumber;
  
  public $customerName;
  
  public $jobType;

  
  public function setBookingAppointmentTimestamp($bookingAppointmentTimestamp)
  {
    $this->bookingAppointmentTimestamp = $bookingAppointmentTimestamp;
  }
  
  public function getBookingAppointmentTimestamp()
  {
    return $this->bookingAppointmentTimestamp;
  }
  
  public function setConsumerEmail($consumerEmail)
  {
    $this->consumerEmail = $consumerEmail;
  }
  
  public function getConsumerEmail()
  {
    return $this->consumerEmail;
  }
  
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
}


class_alias(GoogleAdsHomeservicesLocalservicesV1BookingLead::class, 'Google_Service_Localservices_GoogleAdsHomeservicesLocalservicesV1BookingLead');
