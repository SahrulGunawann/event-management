<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentChunkedDocumentChunkChunkPageHeader extends \Google\Model
{
  protected $pageSpanType = GoogleCloudDocumentaiV1beta2DocumentChunkedDocumentChunkChunkPageSpan::class;
  protected $pageSpanDataType = '';
  
  public $text;

  
  public function setPageSpan(GoogleCloudDocumentaiV1beta2DocumentChunkedDocumentChunkChunkPageSpan $pageSpan)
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


class_alias(GoogleCloudDocumentaiV1beta2DocumentChunkedDocumentChunkChunkPageHeader::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentChunkedDocumentChunkChunkPageHeader');
