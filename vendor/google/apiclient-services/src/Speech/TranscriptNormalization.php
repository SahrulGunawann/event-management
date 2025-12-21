<?php


namespace Google\Service\Speech;

class TranscriptNormalization extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = Entry::class;
  protected $entriesDataType = 'array';

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(TranscriptNormalization::class, 'Google_Service_Speech_TranscriptNormalization');
