<?php


namespace Google\Service\NetworkServices;

class ListWasmPluginVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'wasmPluginVersions';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $wasmPluginVersionsType = WasmPluginVersion::class;
  protected $wasmPluginVersionsDataType = 'array';

  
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
  
  public function setWasmPluginVersions($wasmPluginVersions)
  {
    $this->wasmPluginVersions = $wasmPluginVersions;
  }
  
  public function getWasmPluginVersions()
  {
    return $this->wasmPluginVersions;
  }
}


class_alias(ListWasmPluginVersionsResponse::class, 'Google_Service_NetworkServices_ListWasmPluginVersionsResponse');
