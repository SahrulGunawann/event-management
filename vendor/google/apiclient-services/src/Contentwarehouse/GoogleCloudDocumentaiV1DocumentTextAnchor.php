<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentTextAnchor extends \Google\Collection
{
  protected $collection_key = 'textSegments';
  
  public $content;
  protected $textSegmentsType = GoogleCloudDocumentaiV1DocumentTextAnchorTextSegment::class;
  protected $textSegmentsDataType = 'array';

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setTextSegments($textSegments)
  {
    $this->textSegments = $textSegments;
  }
  
  public function getTextSegments()
  {
    return $this->textSegments;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentTextAnchor::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentTextAnchor');
