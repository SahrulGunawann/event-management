<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentTextAnchorTextSegment extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1DocumentTextAnchorTextSegment::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentTextAnchorTextSegment');
