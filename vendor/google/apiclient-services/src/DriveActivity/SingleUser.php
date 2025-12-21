<?php


namespace Google\Service\DriveActivity;

class SingleUser extends \Google\Model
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


class_alias(SingleUser::class, 'Google_Service_DriveActivity_SingleUser');
