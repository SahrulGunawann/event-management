<?php


namespace Google\Service\Sheets;

class DataSourceObjectReferences extends \Google\Collection
{
  protected $collection_key = 'references';
  protected $referencesType = DataSourceObjectReference::class;
  protected $referencesDataType = 'array';

  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
}


class_alias(DataSourceObjectReferences::class, 'Google_Service_Sheets_DataSourceObjectReferences');
