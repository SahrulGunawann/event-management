<?php


namespace Google\Service\AIPlatformNotebooks;

class RuntimeGuestOsFeature extends \Google\Model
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


class_alias(RuntimeGuestOsFeature::class, 'Google_Service_AIPlatformNotebooks_RuntimeGuestOsFeature');
