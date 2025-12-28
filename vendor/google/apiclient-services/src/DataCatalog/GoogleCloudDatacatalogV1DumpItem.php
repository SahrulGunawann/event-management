<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DumpItem extends \Google\Model
{
  protected $taggedEntryType = GoogleCloudDatacatalogV1TaggedEntry::class;
  protected $taggedEntryDataType = '';

  
  public function setTaggedEntry(GoogleCloudDatacatalogV1TaggedEntry $taggedEntry)
  {
    $this->taggedEntry = $taggedEntry;
  }
  
  public function getTaggedEntry()
  {
    return $this->taggedEntry;
  }
}


class_alias(GoogleCloudDatacatalogV1DumpItem::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DumpItem');
