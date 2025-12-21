<?php


namespace Google\Service\CloudComposer;

class AllowedIpRange extends \Google\Model
{
  
  public $description;
  
  public $value;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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


class_alias(AllowedIpRange::class, 'Google_Service_CloudComposer_AllowedIpRange');
