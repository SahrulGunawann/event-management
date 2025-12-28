<?php


namespace Google\Service\Translate;

class ListGlossariesResponse extends \Google\Collection
{
  protected $collection_key = 'glossaries';
  protected $glossariesType = Glossary::class;
  protected $glossariesDataType = 'array';
  
  public $nextPageToken;

  
  public function setGlossaries($glossaries)
  {
    $this->glossaries = $glossaries;
  }
  
  public function getGlossaries()
  {
    return $this->glossaries;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListGlossariesResponse::class, 'Google_Service_Translate_ListGlossariesResponse');
