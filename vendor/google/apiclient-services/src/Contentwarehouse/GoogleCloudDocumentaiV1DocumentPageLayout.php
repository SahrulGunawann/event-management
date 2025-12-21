<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageLayout extends \Google\Model
{
  
  public const ORIENTATION_ORIENTATION_UNSPECIFIED = 'ORIENTATION_UNSPECIFIED';
  
  public const ORIENTATION_PAGE_UP = 'PAGE_UP';
  
  public const ORIENTATION_PAGE_RIGHT = 'PAGE_RIGHT';
  
  public const ORIENTATION_PAGE_DOWN = 'PAGE_DOWN';
  
  public const ORIENTATION_PAGE_LEFT = 'PAGE_LEFT';
  protected $boundingPolyType = GoogleCloudDocumentaiV1BoundingPoly::class;
  protected $boundingPolyDataType = '';
  
  public $confidence;
  
  public $orientation;
  protected $textAnchorType = GoogleCloudDocumentaiV1DocumentTextAnchor::class;
  protected $textAnchorDataType = '';

  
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
  
  public function setOrientation($orientation)
  {
    $this->orientation = $orientation;
  }
  
  public function getOrientation()
  {
    return $this->orientation;
  }
  
  public function setTextAnchor(GoogleCloudDocumentaiV1DocumentTextAnchor $textAnchor)
  {
    $this->textAnchor = $textAnchor;
  }
  
  public function getTextAnchor()
  {
    return $this->textAnchor;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentPageLayout::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageLayout');
