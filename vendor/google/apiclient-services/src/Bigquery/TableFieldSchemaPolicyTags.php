<?php


namespace Google\Service\Bigquery;

class TableFieldSchemaPolicyTags extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(TableFieldSchemaPolicyTags::class, 'Google_Service_Bigquery_TableFieldSchemaPolicyTags');
