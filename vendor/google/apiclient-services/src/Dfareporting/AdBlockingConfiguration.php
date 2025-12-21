<?php


namespace Google\Service\Dfareporting;

class AdBlockingConfiguration extends \Google\Model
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


class_alias(AdBlockingConfiguration::class, 'Google_Service_Dfareporting_AdBlockingConfiguration');
