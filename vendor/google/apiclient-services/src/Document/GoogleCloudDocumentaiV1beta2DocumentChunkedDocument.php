<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentChunkedDocument extends \Google\Collection
{
  protected $collection_key = 'chunks';
  protected $chunksType = GoogleCloudDocumentaiV1beta2DocumentChunkedDocumentChunk::class;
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


class_alias(GoogleCloudDocumentaiV1beta2DocumentChunkedDocument::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentChunkedDocument');
