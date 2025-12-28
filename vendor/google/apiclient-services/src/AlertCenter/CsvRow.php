<?php


namespace Google\Service\AlertCenter;

class CsvRow extends \Google\Collection
{
  protected $collection_key = 'entries';
  
  public $entries;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(CsvRow::class, 'Google_Service_AlertCenter_CsvRow');
