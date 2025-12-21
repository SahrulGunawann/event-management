<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentChunkedDocumentChunkChunkPageHeader extends \Google\Model
{
  protected $pageSpanType = GoogleCloudDocumentaiV1DocumentChunkedDocumentChunkChunkPageSpan::class;
  protected $pageSpanDataType = '';
  
  public $text;

  
  public function setPageSpan(GoogleCloudDocumentaiV1DocumentChunkedDocumentChunkChunkPageSpan $pageSpan)
  {
    $this->pageSpan = $pageSpan;
  }
  
  public function getPageSpan()
  {
    return $this->pageSpan;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentChunkedDocumentChunkChunkPageHeader::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentChunkedDocumentChunkChunkPageHeader');
