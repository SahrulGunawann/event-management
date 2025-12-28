<?php


namespace Google\Service\Directory;

class GuestAccountInfo extends \Google\Model
{
  
  public $primaryGuestEmail;

  
  public function setPrimaryGuestEmail($primaryGuestEmail)
  {
    $this->primaryGuestEmail = $primaryGuestEmail;
  }
  
  public function getPrimaryGuestEmail()
  {
    return $this->primaryGuestEmail;
  }
}


class_alias(GuestAccountInfo::class, 'Google_Service_Directory_GuestAccountInfo');
