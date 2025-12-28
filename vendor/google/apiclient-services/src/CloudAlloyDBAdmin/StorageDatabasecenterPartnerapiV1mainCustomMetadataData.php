<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainCustomMetadataData extends \Google\Collection
{
  protected $collection_key = 'internalResourceMetadata';
  protected $internalResourceMetadataType = StorageDatabasecenterPartnerapiV1mainInternalResourceMetadata::class;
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


class_alias(StorageDatabasecenterPartnerapiV1mainCustomMetadataData::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainCustomMetadataData');
