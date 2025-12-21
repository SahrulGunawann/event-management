<?php


namespace Google\Service\Dataflow;

class StragglerDebuggingInfo extends \Google\Model
{
  protected $hotKeyType = HotKeyDebuggingInfo::class;
  protected $hotKeyDataType = '';

  
  public function setHotKey(HotKeyDebuggingInfo $hotKey)
  {
    $this->hotKey = $hotKey;
  }
  
  public function getHotKey()
  {
    return $this->hotKey;
  }
}


class_alias(StragglerDebuggingInfo::class, 'Google_Service_Dataflow_StragglerDebuggingInfo');
