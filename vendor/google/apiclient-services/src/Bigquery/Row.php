<?php


namespace Google\Service\Bigquery;

class Row extends \Google\Collection
{
  protected $collection_key = 'entries';
  
  public $actualLabel;
  protected $entriesType = Entry::class;
  protected $entriesDataType = 'array';

  
  public function setActualLabel($actualLabel)
  {
    $this->actualLabel = $actualLabel;
  }
  
  public function getActualLabel()
  {
    return $this->actualLabel;
  }
  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(Row::class, 'Google_Service_Bigquery_Row');
