<?php


namespace Google\Service\Translate;

class ListGlossaryEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'glossaryEntries';
  protected $glossaryEntriesType = GlossaryEntry::class;
  protected $glossaryEntriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setGlossaryEntries($glossaryEntries)
  {
    $this->glossaryEntries = $glossaryEntries;
  }
  
  public function getGlossaryEntries()
  {
    return $this->glossaryEntries;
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


class_alias(ListGlossaryEntriesResponse::class, 'Google_Service_Translate_ListGlossaryEntriesResponse');
