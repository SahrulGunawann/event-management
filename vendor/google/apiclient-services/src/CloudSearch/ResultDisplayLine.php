<?php


namespace Google\Service\CloudSearch;

class ResultDisplayLine extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = ResultDisplayField::class;
  protected $fieldsDataType = 'array';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(ResultDisplayLine::class, 'Google_Service_CloudSearch_ResultDisplayLine');
