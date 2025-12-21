<?php


namespace Google\Service\AppHub;

class ListExtendedMetadataSchemasResponse extends \Google\Collection
{
  protected $collection_key = 'extendedMetadataSchemas';
  protected $extendedMetadataSchemasType = ExtendedMetadataSchema::class;
  protected $extendedMetadataSchemasDataType = 'array';
  
  public $nextPageToken;

  
  public function setExtendedMetadataSchemas($extendedMetadataSchemas)
  {
    $this->extendedMetadataSchemas = $extendedMetadataSchemas;
  }
  
  public function getExtendedMetadataSchemas()
  {
    return $this->extendedMetadataSchemas;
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


class_alias(ListExtendedMetadataSchemasResponse::class, 'Google_Service_AppHub_ListExtendedMetadataSchemasResponse');
