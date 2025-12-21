<?php


namespace Google\Service\DisplayVideo;

class BulkEditNegativeKeywordsResponse extends \Google\Collection
{
  protected $collection_key = 'negativeKeywords';
  protected $negativeKeywordsType = NegativeKeyword::class;
  protected $negativeKeywordsDataType = 'array';

  
  public function setNegativeKeywords($negativeKeywords)
  {
    $this->negativeKeywords = $negativeKeywords;
  }
  
  public function getNegativeKeywords()
  {
    return $this->negativeKeywords;
  }
}


class_alias(BulkEditNegativeKeywordsResponse::class, 'Google_Service_DisplayVideo_BulkEditNegativeKeywordsResponse');
