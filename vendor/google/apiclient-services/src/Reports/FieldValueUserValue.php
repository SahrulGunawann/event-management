<?php


namespace Google\Service\Reports;

class FieldValueUserValue extends \Google\Model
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


class_alias(FieldValueUserValue::class, 'Google_Service_Reports_FieldValueUserValue');
