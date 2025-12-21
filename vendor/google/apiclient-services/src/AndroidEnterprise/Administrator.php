<?php


namespace Google\Service\AndroidEnterprise;

class Administrator extends \Google\Model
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


class_alias(Administrator::class, 'Google_Service_AndroidEnterprise_Administrator');
