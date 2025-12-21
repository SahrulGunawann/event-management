<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentTextAnchorTextSegment extends \Google\Model
{
  
  public $endIndex;
  
  public $startIndex;

  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentTextAnchorTextSegment::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentTextAnchorTextSegment');
