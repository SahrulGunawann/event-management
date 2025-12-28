<?php


namespace Google\Service\TrafficDirectorService;

class ListenersConfigDump extends \Google\Collection
{
  protected $collection_key = 'staticListeners';
  protected $dynamicListenersType = DynamicListener::class;
  protected $dynamicListenersDataType = 'array';
  protected $staticListenersType = StaticListener::class;
  protected $staticListenersDataType = 'array';
  
  public $versionInfo;

  
  public function setDynamicListeners($dynamicListeners)
  {
    $this->dynamicListeners = $dynamicListeners;
  }
  
  public function getDynamicListeners()
  {
    return $this->dynamicListeners;
  }
  
  public function setStaticListeners($staticListeners)
  {
    $this->staticListeners = $staticListeners;
  }
  
  public function getStaticListeners()
  {
    return $this->staticListeners;
  }
  
  public function setVersionInfo($versionInfo)
  {
    $this->versionInfo = $versionInfo;
  }
  
  public function getVersionInfo()
  {
    return $this->versionInfo;
  }
}


class_alias(ListenersConfigDump::class, 'Google_Service_TrafficDirectorService_ListenersConfigDump');
