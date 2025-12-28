<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableCell extends \Google\Collection
{
  protected $collection_key = 'blocks';
  protected $blocksType = GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlock::class;
  protected $blocksDataType = 'array';
  
  public $colSpan;
  
  public $rowSpan;

  
  public function setBlocks($blocks)
  {
    $this->blocks = $blocks;
  }
  
  public function getBlocks()
  {
    return $this->blocks;
  }
  
  public function setColSpan($colSpan)
  {
    $this->colSpan = $colSpan;
  }
  
  public function getColSpan()
  {
    return $this->colSpan;
  }
  
  public function setRowSpan($rowSpan)
  {
    $this->rowSpan = $rowSpan;
  }
  
  public function getRowSpan()
  {
    return $this->rowSpan;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableCell::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableCell');
