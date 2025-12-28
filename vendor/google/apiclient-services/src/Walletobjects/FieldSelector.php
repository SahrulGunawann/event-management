<?php


namespace Google\Service\Walletobjects;

class FieldSelector extends \Google\Collection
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


class_alias(FieldSelector::class, 'Google_Service_Walletobjects_FieldSelector');
