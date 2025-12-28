<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p2beta1Block extends \Google\Collection
{
  
  public const BLOCK_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const BLOCK_TYPE_TEXT = 'TEXT';
  
  public const BLOCK_TYPE_TABLE = 'TABLE';
  
  public const BLOCK_TYPE_PICTURE = 'PICTURE';
  
  public const BLOCK_TYPE_RULER = 'RULER';
  
  public const BLOCK_TYPE_BARCODE = 'BARCODE';
  protected $collection_key = 'paragraphs';
  
  public $blockType;
  protected $boundingBoxType = GoogleCloudVisionV1p2beta1BoundingPoly::class;
  protected $boundingBoxDataType = '';
  
  public $confidence;
  protected $paragraphsType = GoogleCloudVisionV1p2beta1Paragraph::class;
  protected $paragraphsDataType = 'array';
  protected $propertyType = GoogleCloudVisionV1p2beta1TextAnnotationTextProperty::class;
  protected $propertyDataType = '';

  
  public function setBlockType($blockType)
  {
    $this->blockType = $blockType;
  }
  
  public function getBlockType()
  {
    return $this->blockType;
  }
  
  public function setBoundingBox(GoogleCloudVisionV1p2beta1BoundingPoly $boundingBox)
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
  
  public function setProperty(GoogleCloudVisionV1p2beta1TextAnnotationTextProperty $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
}


class_alias(GoogleCloudVisionV1p2beta1Block::class, 'Google_Service_Vision_GoogleCloudVisionV1p2beta1Block');
