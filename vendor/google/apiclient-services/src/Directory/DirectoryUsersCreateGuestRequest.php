<?php


namespace Google\Service\Directory;

class DirectoryUsersCreateGuestRequest extends \Google\Model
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


class_alias(DirectoryUsersCreateGuestRequest::class, 'Google_Service_Directory_DirectoryUsersCreateGuestRequest');
