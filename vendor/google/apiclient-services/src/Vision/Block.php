<?php


namespace Google\Service\Vision;

class Block extends \Google\Collection
{
  
  public const BLOCK_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const BLOCK_TYPE_TEXT = 'TEXT';
  
  public const BLOCK_TYPE_TABLE = 'TABLE';
  
  public const BLOCK_TYPE_PICTURE = 'PICTURE';
  
  public const BLOCK_TYPE_RULER = 'RULER';
  
  public const BLOCK_TYPE_BARCODE = 'BARCODE';
  protected $collection_key = 'paragraphs';
  
  public $blockType;
  protected $boundingBoxType = BoundingPoly::class;
  protected $boundingBoxDataType = '';
  
  public $confidence;
  protected $paragraphsType = Paragraph::class;
  protected $paragraphsDataType = 'array';
  protected $propertyType = TextProperty::class;
  protected $propertyDataType = '';

  
  public function setBlockType($blockType)
  {
    $this->blockType = $blockType;
  }
  
  public function getBlockType()
  {
    return $this->blockType;
  }
  
  public function setBoundingBox(BoundingPoly $boundingBox)
  {
    $this->boundingBox = $boundingBox;
  }
  
  public function getBoundingBox()
  {
    return $this->boundingBox;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setParagraphs($paragraphs)
  {
    $this->paragraphs = $paragraphs;
  }
  
  public function getParagraphs()
  {
    return $this->paragraphs;
  }
  
  public function setProperty(TextProperty $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
}


class_alias(Block::class, 'Google_Service_Vision_Block');
