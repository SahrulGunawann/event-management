<?php


namespace Google\Service\Firestore;

class Projection extends \Google\Collection
{
  protected $collection_key = 'fields';
  protected $fieldsType = FieldReference::class;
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


class_alias(Projection::class, 'Google_Service_Firestore_Projection');
