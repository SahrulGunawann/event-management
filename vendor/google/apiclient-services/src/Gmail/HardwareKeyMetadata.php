<?php


namespace Google\Service\Gmail;

class HardwareKeyMetadata extends \Google\Model
{
  
  public $description;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(HardwareKeyMetadata::class, 'Google_Service_Gmail_HardwareKeyMetadata');
