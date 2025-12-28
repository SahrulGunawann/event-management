<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1TaggedEntry extends \Google\Collection
{
  protected $collection_key = 'presentTags';
  protected $absentTagsType = GoogleCloudDatacatalogV1Tag::class;
  protected $absentTagsDataType = 'array';
  protected $presentTagsType = GoogleCloudDatacatalogV1Tag::class;
  protected $presentTagsDataType = 'array';
  protected $v1EntryType = GoogleCloudDatacatalogV1Entry::class;
  protected $v1EntryDataType = '';

  
  public function setAbsentTags($absentTags)
  {
    $this->absentTags = $absentTags;
  }
  
  public function getAbsentTags()
  {
    return $this->absentTags;
  }
  
  public function setPresentTags($presentTags)
  {
    $this->presentTags = $presentTags;
  }
  
  public function getPresentTags()
  {
    return $this->presentTags;
  }
  
  public function setV1Entry(GoogleCloudDatacatalogV1Entry $v1Entry)
  {
    $this->v1Entry = $v1Entry;
  }
  
  public function getV1Entry()
  {
    return $this->v1Entry;
  }
}


class_alias(GoogleCloudDatacatalogV1TaggedEntry::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1TaggedEntry');
