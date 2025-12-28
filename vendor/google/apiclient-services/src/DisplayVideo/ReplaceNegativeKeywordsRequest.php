<?php


namespace Google\Service\DisplayVideo;

class ReplaceNegativeKeywordsRequest extends \Google\Collection
{
  protected $collection_key = 'newNegativeKeywords';
  protected $newNegativeKeywordsType = NegativeKeyword::class;
  protected $newNegativeKeywordsDataType = 'array';

  
  public function setNewNegativeKeywords($newNegativeKeywords)
  {
    $this->newNegativeKeywords = $newNegativeKeywords;
  }
  
  public function getNewNegativeKeywords()
  {
    return $this->newNegativeKeywords;
  }
}


class_alias(ReplaceNegativeKeywordsRequest::class, 'Google_Service_DisplayVideo_ReplaceNegativeKeywordsRequest');
