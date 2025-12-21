<?php


namespace Google\Service\Bigquery;

class GetServiceAccountResponse extends \Google\Model
{
  
  public $email;
  
  public $kind;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(GetServiceAccountResponse::class, 'Google_Service_Bigquery_GetServiceAccountResponse');
