<?php


namespace Google\Service\Container;

class WritableCgroups extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(WritableCgroups::class, 'Google_Service_Container_WritableCgroups');
