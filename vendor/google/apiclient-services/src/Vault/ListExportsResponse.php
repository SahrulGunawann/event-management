<?php


namespace Google\Service\Vault;

class ListExportsResponse extends \Google\Collection
{
  protected $collection_key = 'exports';
  protected $exportsType = Export::class;
  protected $exportsDataType = 'array';
  
  public $nextPageToken;

  
  public function setExports($exports)
  {
    $this->exports = $exports;
  }
  
  public function getExports()
  {
    return $this->exports;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListExportsResponse::class, 'Google_Service_Vault_ListExportsResponse');
