<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentChunkedDocument extends \Google\Collection
{
  protected $collection_key = 'chunks';
  protected $chunksType = GoogleCloudDocumentaiV1DocumentChunkedDocumentChunk::class;
  protected $chunksDataType = 'array';

  
  public function setChunks($chunks)
  {
    $this->chunks = $chunks;
  }
  
  public function getChunks()
  {
    return $this->chunks;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentChunkedDocument::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentChunkedDocument');
