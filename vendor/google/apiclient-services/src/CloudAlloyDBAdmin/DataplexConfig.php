<?php


namespace Google\Service\CloudAlloyDBAdmin;

class DataplexConfig extends \Google\Model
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


class_alias(DataplexConfig::class, 'Google_Service_CloudAlloyDBAdmin_DataplexConfig');
