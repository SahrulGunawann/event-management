<?php


namespace Google\Service\NetworkServices;

class ListWasmPluginsResponse extends \Google\Collection
{
  protected $collection_key = 'wasmPlugins';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $wasmPluginsType = WasmPlugin::class;
  protected $wasmPluginsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
  
  public function setWasmPlugins($wasmPlugins)
  {
    $this->wasmPlugins = $wasmPlugins;
  }
  
  public function getWasmPlugins()
  {
    return $this->wasmPlugins;
  }
}


class_alias(ListWasmPluginsResponse::class, 'Google_Service_NetworkServices_ListWasmPluginsResponse');
