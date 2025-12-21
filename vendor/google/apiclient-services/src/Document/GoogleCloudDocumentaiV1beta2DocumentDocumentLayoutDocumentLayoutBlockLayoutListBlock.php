<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentDocumentLayoutDocumentLayoutBlockLayoutListBlock extends \Google\Collection
{
  protected $collection_key = 'listEntries';
  protected $listEntriesType = GoogleCloudDocumentaiV1beta2DocumentDocumentLayoutDocumentLayoutBlockLayoutListEntry::class;
  protected $listEntriesDataType = 'array';
  
  public $type;

  
  public function setListEntries($listEntries)
  {
    $this->listEntries = $listEntries;
  }
  
  public function getListEntries()
  {
    return $this->listEntries;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDocumentaiV1beta2DocumentDocumentLayoutDocumentLayoutBlockLayoutListBlock::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentDocumentLayoutDocumentLayoutBlockLayoutListBlock');
