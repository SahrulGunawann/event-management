<?php


namespace Google\Service\BigtableAdmin;

class ListSchemaBundlesResponse extends \Google\Collection
{
  protected $collection_key = 'schemaBundles';
  
  public $nextPageToken;
  protected $schemaBundlesType = SchemaBundle::class;
  protected $schemaBundlesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSchemaBundles($schemaBundles)
  {
    $this->schemaBundles = $schemaBundles;
  }
  
  public function getSchemaBundles()
  {
    return $this->schemaBundles;
  }
}


class_alias(ListSchemaBundlesResponse::class, 'Google_Service_BigtableAdmin_ListSchemaBundlesResponse');
