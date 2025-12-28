<?php


namespace Google\Service\DriveActivity;

class Text extends \Google\Model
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


class_alias(Text::class, 'Google_Service_DriveActivity_Text');
