<?php


namespace Google\Service\Dfareporting;

class EventTagOverride extends \Google\Model
{
  
  public $enabled;
  
  public $id;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(EventTagOverride::class, 'Google_Service_Dfareporting_EventTagOverride');
