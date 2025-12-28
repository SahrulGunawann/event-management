<?php


namespace Google\Service\CloudRedis;

class CustomMetadataData extends \Google\Collection
{
  protected $collection_key = 'internalResourceMetadata';
  protected $internalResourceMetadataType = InternalResourceMetadata::class;
  protected $internalResourceMetadataDataType = 'array';

  
  public function setInternalResourceMetadata($internalResourceMetadata)
  {
    $this->internalResourceMetadata = $internalResourceMetadata;
  }
  
  public function getInternalResourceMetadata()
  {
    return $this->internalResourceMetadata;
  }
}


class_alias(CustomMetadataData::class, 'Google_Service_CloudRedis_CustomMetadataData');
