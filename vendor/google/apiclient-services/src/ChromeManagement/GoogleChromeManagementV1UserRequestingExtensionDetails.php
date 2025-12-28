<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1UserRequestingExtensionDetails extends \Google\Model
{
  
  public $email;
  
  public $justification;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setJustification($justification)
  {
    $this->justification = $justification;
  }
  
  public function getJustification()
  {
    return $this->justification;
  }
}


class_alias(GoogleChromeManagementV1UserRequestingExtensionDetails::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1UserRequestingExtensionDetails');
