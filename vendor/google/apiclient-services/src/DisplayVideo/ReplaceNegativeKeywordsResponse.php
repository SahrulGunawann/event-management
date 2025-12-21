<?php


namespace Google\Service\DisplayVideo;

class ReplaceNegativeKeywordsResponse extends \Google\Collection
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


class_alias(ReplaceNegativeKeywordsResponse::class, 'Google_Service_DisplayVideo_ReplaceNegativeKeywordsResponse');
