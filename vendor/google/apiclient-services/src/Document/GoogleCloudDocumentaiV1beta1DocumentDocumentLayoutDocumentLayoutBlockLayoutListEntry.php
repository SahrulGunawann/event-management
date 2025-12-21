<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlockLayoutListEntry extends \Google\Collection
{
  protected $collection_key = 'blocks';
  protected $blocksType = GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlock::class;
  protected $blocksDataType = 'array';

  
  public function setBlocks($blocks)
  {
    $this->blocks = $blocks;
  }
  
  public function getBlocks()
  {
    return $this->blocks;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlockLayoutListEntry::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlockLayoutListEntry');
