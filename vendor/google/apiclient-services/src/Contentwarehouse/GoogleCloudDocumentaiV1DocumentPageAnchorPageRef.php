<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageAnchorPageRef extends \Google\Model
{
  
  public const LAYOUT_TYPE_LAYOUT_TYPE_UNSPECIFIED = 'LAYOUT_TYPE_UNSPECIFIED';
  
  public const LAYOUT_TYPE_BLOCK = 'BLOCK';
  
  public const LAYOUT_TYPE_PARAGRAPH = 'PARAGRAPH';
  
  public const LAYOUT_TYPE_LINE = 'LINE';
  
  public const LAYOUT_TYPE_TOKEN = 'TOKEN';
  
  public const LAYOUT_TYPE_VISUAL_ELEMENT = 'VISUAL_ELEMENT';
  
  public const LAYOUT_TYPE_TABLE = 'TABLE';
  
  public const LAYOUT_TYPE_FORM_FIELD = 'FORM_FIELD';
  protected $boundingPolyType = GoogleCloudDocumentaiV1BoundingPoly::class;
  protected $boundingPolyDataType = '';
  
  public $confidence;
  
  public $layoutId;
  
  public $layoutType;
  
  public $page;

  
  public function setBoundingPoly(GoogleCloudDocumentaiV1BoundingPoly $boundingPoly)
  {
    $this->boundingPoly = $boundingPoly;
  }
  
  public function getBoundingPoly()
  {
    return $this->boundingPoly;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setLayoutId($layoutId)
  {
    $this->layoutId = $layoutId;
  }
  
  public function getLayoutId()
  {
    return $this->layoutId;
  }
  
  public function setLayoutType($layoutType)
  {
    $this->layoutType = $layoutType;
  }
  
  public function getLayoutType()
  {
    return $this->layoutType;
  }
  
  public function setPage($page)
  {
    $this->page = $page;
  }
  
  public function getPage()
  {
    return $this->page;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentPageAnchorPageRef::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageAnchorPageRef');
