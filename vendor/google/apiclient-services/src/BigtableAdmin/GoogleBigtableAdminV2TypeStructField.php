<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeStructField extends \Google\Model
{
  
  public $fieldName;
  protected $typeType = Type::class;
  protected $typeDataType = '';

  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setType(Type $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleBigtableAdminV2TypeStructField::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeStructField');
