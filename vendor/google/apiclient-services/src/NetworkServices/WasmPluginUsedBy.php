<?php


namespace Google\Service\NetworkServices;

class WasmPluginUsedBy extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(WasmPluginUsedBy::class, 'Google_Service_NetworkServices_WasmPluginUsedBy');
