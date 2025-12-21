<?php


namespace Google\Service\Container;

class DefaultSnatStatus extends \Google\Model
{
  
  public $disabled;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
}


class_alias(DefaultSnatStatus::class, 'Google_Service_Container_DefaultSnatStatus');
