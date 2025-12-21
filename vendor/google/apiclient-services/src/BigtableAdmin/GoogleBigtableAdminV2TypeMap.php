<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeMap extends \Google\Model
{
  protected $keyTypeType = Type::class;
  protected $keyTypeDataType = '';
  protected $valueTypeType = Type::class;
  protected $valueTypeDataType = '';

  
  public function setKeyType(Type $keyType)
  {
    $this->keyType = $keyType;
  }
  
  public function getKeyType()
  {
    return $this->keyType;
  }
  
  public function setValueType(Type $valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(GoogleBigtableAdminV2TypeMap::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeMap');
