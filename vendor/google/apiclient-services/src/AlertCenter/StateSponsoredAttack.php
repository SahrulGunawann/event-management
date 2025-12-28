<?php


namespace Google\Service\AlertCenter;

class StateSponsoredAttack extends \Google\Model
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


class_alias(StateSponsoredAttack::class, 'Google_Service_AlertCenter_StateSponsoredAttack');
