<?php


namespace Google\Service\AIPlatformNotebooks;

class CheckAuthorizationRequest extends \Google\Model
{
  
  public $authorizationDetails;

  
  public function setAuthorizationDetails($authorizationDetails)
  {
    $this->authorizationDetails = $authorizationDetails;
  }
  
  public function getAuthorizationDetails()
  {
    return $this->authorizationDetails;
  }
}


class_alias(CheckAuthorizationRequest::class, 'Google_Service_AIPlatformNotebooks_CheckAuthorizationRequest');
