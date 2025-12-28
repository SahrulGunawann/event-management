<?php


namespace Google\Service\DataprocMetastore;

class ListMetadataImportsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $metadataImportsType = MetadataImport::class;
  protected $metadataImportsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMetadataImports($metadataImports)
  {
    $this->metadataImports = $metadataImports;
  }
  
  public function getMetadataImports()
  {
    return $this->metadataImports;
  }
  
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
}


class_alias(ListMetadataImportsResponse::class, 'Google_Service_DataprocMetastore_ListMetadataImportsResponse');
