<?php


namespace Google\Service\DriveActivity;

class Selection extends \Google\Model
{
  
  public $displayName;
  
  public $value;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Selection::class, 'Google_Service_DriveActivity_Selection');
