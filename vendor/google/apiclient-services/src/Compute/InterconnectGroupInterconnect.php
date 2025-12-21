<?php


namespace Google\Service\Compute;

class InterconnectGroupInterconnect extends \Google\Model
{
  
  public $interconnect;

  
  public function setInterconnect($interconnect)
  {
    $this->interconnect = $interconnect;
  }
  
  public function getInterconnect()
  {
    return $this->interconnect;
  }
}


class_alias(InterconnectGroupInterconnect::class, 'Google_Service_Compute_InterconnectGroupInterconnect');
