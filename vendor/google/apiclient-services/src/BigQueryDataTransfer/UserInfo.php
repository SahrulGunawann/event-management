<?php


namespace Google\Service\BigQueryDataTransfer;

class UserInfo extends \Google\Model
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


class_alias(UserInfo::class, 'Google_Service_BigQueryDataTransfer_UserInfo');
