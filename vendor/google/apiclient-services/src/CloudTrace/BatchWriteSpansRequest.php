<?php


namespace Google\Service\CloudTrace;

class BatchWriteSpansRequest extends \Google\Collection
{
  protected $collection_key = 'spans';
  protected $spansType = Span::class;
  protected $spansDataType = 'array';

  
  public function setSpans($spans)
  {
    $this->spans = $spans;
  }
  
  public function getSpans()
  {
    return $this->spans;
  }
}


class_alias(BatchWriteSpansRequest::class, 'Google_Service_CloudTrace_BatchWriteSpansRequest');
