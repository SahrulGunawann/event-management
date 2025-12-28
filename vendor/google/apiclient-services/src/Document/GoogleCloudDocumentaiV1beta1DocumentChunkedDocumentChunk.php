<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentChunkedDocumentChunk extends \Google\Collection
{
  protected $collection_key = 'sourceBlockIds';
  
  public $chunkId;
  
  public $content;
  protected $pageFootersType = GoogleCloudDocumentaiV1beta1DocumentChunkedDocumentChunkChunkPageFooter::class;
  protected $pageFootersDataType = 'array';
  protected $pageHeadersType = GoogleCloudDocumentaiV1beta1DocumentChunkedDocumentChunkChunkPageHeader::class;
  protected $pageHeadersDataType = 'array';
  protected $pageSpanType = GoogleCloudDocumentaiV1beta1DocumentChunkedDocumentChunkChunkPageSpan::class;
  protected $pageSpanDataType = '';
  
  public $sourceBlockIds;

  
  public function setChunkId($chunkId)
  {
    $this->chunkId = $chunkId;
  }
  
  public function getChunkId()
  {
    return $this->chunkId;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setPageFooters($pageFooters)
  {
    $this->pageFooters = $pageFooters;
  }
  
  public function getPageFooters()
  {
    return $this->pageFooters;
  }
  
  public function setPageHeaders($pageHeaders)
  {
    $this->pageHeaders = $pageHeaders;
  }
  
  public function getPageHeaders()
  {
    return $this->pageHeaders;
  }
  
  public function setPageSpan(GoogleCloudDocumentaiV1beta1DocumentChunkedDocumentChunkChunkPageSpan $pageSpan)
  {
    $this->pageSpan = $pageSpan;
  }
  
  public function getPageSpan()
  {
    return $this->pageSpan;
  }
  
  public function setSourceBlockIds($sourceBlockIds)
  {
    $this->sourceBlockIds = $sourceBlockIds;
  }
  
  public function getSourceBlockIds()
  {
    return $this->sourceBlockIds;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentChunkedDocumentChunk::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentChunkedDocumentChunk');
