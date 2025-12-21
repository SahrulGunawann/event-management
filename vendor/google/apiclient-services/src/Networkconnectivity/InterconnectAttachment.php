<?php


namespace Google\Service\Networkconnectivity;

class InterconnectAttachment extends \Google\Model
{
  
  public $region;

  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(InterconnectAttachment::class, 'Google_Service_Networkconnectivity_InterconnectAttachment');
