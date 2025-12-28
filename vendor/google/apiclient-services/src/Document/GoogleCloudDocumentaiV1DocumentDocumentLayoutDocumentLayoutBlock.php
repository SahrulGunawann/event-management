<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlock extends \Google\Model
{
  
  public $blockId;
  protected $boundingBoxType = GoogleCloudDocumentaiV1BoundingPoly::class;
  protected $boundingBoxDataType = '';
  protected $listBlockType = GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutListBlock::class;
  protected $listBlockDataType = '';
  protected $pageSpanType = GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutPageSpan::class;
  protected $pageSpanDataType = '';
  protected $tableBlockType = GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableBlock::class;
  protected $tableBlockDataType = '';
  protected $textBlockType = GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutTextBlock::class;
  protected $textBlockDataType = '';

  
  public function setBlockId($blockId)
  {
    $this->blockId = $blockId;
  }
  
  public function getBlockId()
  {
    return $this->blockId;
  }
  
  public function setBoundingBox(GoogleCloudDocumentaiV1BoundingPoly $boundingBox)
  {
    $this->boundingBox = $boundingBox;
  }
  
  public function getBoundingBox()
  {
    return $this->boundingBox;
  }
  
  public function setListBlock(GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutListBlock $listBlock)
  {
    $this->listBlock = $listBlock;
  }
  
  public function getListBlock()
  {
    return $this->listBlock;
  }
  
  public function setPageSpan(GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutPageSpan $pageSpan)
  {
    $this->pageSpan = $pageSpan;
  }
  
  public function getPageSpan()
  {
    return $this->pageSpan;
  }
  
  public function setTableBlock(GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutTableBlock $tableBlock)
  {
    $this->tableBlock = $tableBlock;
  }
  
  public function getTableBlock()
  {
    return $this->tableBlock;
  }
  
  public function setTextBlock(GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlockLayoutTextBlock $textBlock)
  {
    $this->textBlock = $textBlock;
  }
  
  public function getTextBlock()
  {
    return $this->textBlock;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlock::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentDocumentLayoutDocumentLayoutBlock');
