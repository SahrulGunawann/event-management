<?php


namespace Google\Service\OracleDatabase;

class CustomerContact extends \Google\Model
{
  
  public $email;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
}


class_alias(CustomerContact::class, 'Google_Service_OracleDatabase_CustomerContact');
