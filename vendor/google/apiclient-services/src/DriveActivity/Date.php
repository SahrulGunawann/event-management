<?php


namespace Google\Service\DriveActivity;

class Date extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Date::class, 'Google_Service_DriveActivity_Date');
