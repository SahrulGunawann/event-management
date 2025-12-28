<?php


namespace Google\Service\CloudSearch;

class DebugOptions extends \Google\Model
{
  
  public $enableDebugging;

  
  public function setEnableDebugging($enableDebugging)
  {
    $this->enableDebugging = $enableDebugging;
  }
  
  public function getEnableDebugging()
  {
    return $this->enableDebugging;
  }
}


class_alias(DebugOptions::class, 'Google_Service_CloudSearch_DebugOptions');
