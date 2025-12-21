<?php


namespace Google\Service\Dfareporting;

class ContextualKeywordTargeting extends \Google\Collection
{
  protected $collection_key = 'keywords';
  protected $keywordsType = ContextualKeyword::class;
  protected $keywordsDataType = 'array';

  
  public function setKeywords($keywords)
  {
    $this->keywords = $keywords;
  }
  
  public function getKeywords()
  {
    return $this->keywords;
  }
}


class_alias(ContextualKeywordTargeting::class, 'Google_Service_Dfareporting_ContextualKeywordTargeting');
