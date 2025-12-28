<?php


namespace Google\Service\DriveActivity;

class DriveactivityInteger extends \Google\Model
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


class_alias(DriveactivityInteger::class, 'Google_Service_DriveActivity_DriveactivityInteger');
