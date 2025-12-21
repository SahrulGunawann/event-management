<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeArray extends \Google\Model
{
  protected $elementTypeType = Type::class;
  protected $elementTypeDataType = '';

  
  public function setElementType(Type $elementType)
  {
    $this->elementType = $elementType;
  }
  
  public function getElementType()
  {
    return $this->elementType;
  }
}


class_alias(GoogleBigtableAdminV2TypeArray::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeArray');
