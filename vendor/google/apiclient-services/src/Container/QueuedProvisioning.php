<?php


namespace Google\Service\Container;

class QueuedProvisioning extends \Google\Model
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


class_alias(QueuedProvisioning::class, 'Google_Service_Container_QueuedProvisioning');
