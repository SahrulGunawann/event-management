<?php


namespace Google\Service\AIPlatformNotebooks;

class GuestOsFeature extends \Google\Model
{
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GuestOsFeature::class, 'Google_Service_AIPlatformNotebooks_GuestOsFeature');
