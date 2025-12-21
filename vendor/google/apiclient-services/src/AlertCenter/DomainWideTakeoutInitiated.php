<?php


namespace Google\Service\AlertCenter;

class DomainWideTakeoutInitiated extends \Google\Model
{
  
  public $email;
  
  public $takeoutRequestId;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setTakeoutRequestId($takeoutRequestId)
  {
    $this->takeoutRequestId = $takeoutRequestId;
  }
  
  public function getTakeoutRequestId()
  {
    return $this->takeoutRequestId;
  }
}


class_alias(DomainWideTakeoutInitiated::class, 'Google_Service_AlertCenter_DomainWideTakeoutInitiated');
