<?php


namespace Google\Service\ShoppingContent;

class OnboardBuyOnGoogleProgramRequest extends \Google\Model
{
  
  public $customerServiceEmail;

  
  public function setCustomerServiceEmail($customerServiceEmail)
  {
    $this->customerServiceEmail = $customerServiceEmail;
  }
  
  public function getCustomerServiceEmail()
  {
    return $this->customerServiceEmail;
  }
}


class_alias(OnboardBuyOnGoogleProgramRequest::class, 'Google_Service_ShoppingContent_OnboardBuyOnGoogleProgramRequest');
