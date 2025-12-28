<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentPageLayout extends \Google\Model
{
  protected $boundingPolyType = GoogleCloudDocumentaiV1beta1BoundingPoly::class;
  protected $boundingPolyDataType = '';
  
  public $confidence;
  
  public $orientation;
  protected $textAnchorType = GoogleCloudDocumentaiV1beta1DocumentTextAnchor::class;
  protected $textAnchorDataType = '';

  
  public function setBoundingPoly(GoogleCloudDocumentaiV1beta1BoundingPoly $boundingPoly)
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
  
  public function setTextAnchor(GoogleCloudDocumentaiV1beta1DocumentTextAnchor $textAnchor)
  {
    $this->textAnchor = $textAnchor;
  }
  
  public function getTextAnchor()
  {
    return $this->textAnchor;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentPageLayout::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentPageLayout');
