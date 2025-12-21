<?php


namespace Google\Service\Dataflow;

class HotKeyDebuggingInfo extends \Google\Model
{
  protected $detectedHotKeysType = HotKeyInfo::class;
  protected $detectedHotKeysDataType = 'map';

  
  public function setDetectedHotKeys($detectedHotKeys)
  {
    $this->detectedHotKeys = $detectedHotKeys;
  }
  
  public function getDetectedHotKeys()
  {
    return $this->detectedHotKeys;
  }
}


class_alias(HotKeyDebuggingInfo::class, 'Google_Service_Dataflow_HotKeyDebuggingInfo');
