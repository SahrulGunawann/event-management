<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPageAnchorPageRef extends \Google\Model
{
  protected $boundingPolyType = GoogleCloudDocumentaiV1beta2BoundingPoly::class;
  protected $boundingPolyDataType = '';
  
  public $confidence;
  
  public $layoutId;
  
  public $layoutType;
  
  public $page;

  
  public function setBoundingPoly(GoogleCloudDocumentaiV1beta2BoundingPoly $boundingPoly)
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


class_alias(GoogleCloudDocumentaiV1beta2DocumentPageAnchorPageRef::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPageAnchorPageRef');
