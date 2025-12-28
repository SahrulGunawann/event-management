<?php


namespace Google\Service\DisplayVideo;

class BulkEditNegativeKeywordsRequest extends \Google\Collection
{
  protected $collection_key = 'deletedNegativeKeywords';
  protected $createdNegativeKeywordsType = NegativeKeyword::class;
  protected $createdNegativeKeywordsDataType = 'array';
  
  public $deletedNegativeKeywords;

  
  public function setCreatedNegativeKeywords($createdNegativeKeywords)
  {
    $this->createdNegativeKeywords = $createdNegativeKeywords;
  }
  
  public function getCreatedNegativeKeywords()
  {
    return $this->createdNegativeKeywords;
  }
  
  public function setDeletedNegativeKeywords($deletedNegativeKeywords)
  {
    $this->deletedNegativeKeywords = $deletedNegativeKeywords;
  }
  
  public function getDeletedNegativeKeywords()
  {
    return $this->deletedNegativeKeywords;
  }
}


class_alias(BulkEditNegativeKeywordsRequest::class, 'Google_Service_DisplayVideo_BulkEditNegativeKeywordsRequest');
