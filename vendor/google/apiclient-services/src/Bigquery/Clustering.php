<?php


namespace Google\Service\Bigquery;

class Clustering extends \Google\Collection
{
  protected $collection_key = 'fields';
  
  public $fields;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(Clustering::class, 'Google_Service_Bigquery_Clustering');
