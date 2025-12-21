<?php


namespace Google\Service\BigtableAdmin;

class Type extends \Google\Model
{
  protected $aggregateTypeType = GoogleBigtableAdminV2TypeAggregate::class;
  protected $aggregateTypeDataType = '';
  protected $arrayTypeType = GoogleBigtableAdminV2TypeArray::class;
  protected $arrayTypeDataType = '';
  protected $boolTypeType = GoogleBigtableAdminV2TypeBool::class;
  protected $boolTypeDataType = '';
  protected $bytesTypeType = GoogleBigtableAdminV2TypeBytes::class;
  protected $bytesTypeDataType = '';
  protected $dateTypeType = GoogleBigtableAdminV2TypeDate::class;
  protected $dateTypeDataType = '';
  protected $enumTypeType = GoogleBigtableAdminV2TypeEnum::class;
  protected $enumTypeDataType = '';
  protected $float32TypeType = GoogleBigtableAdminV2TypeFloat32::class;
  protected $float32TypeDataType = '';
  protected $float64TypeType = GoogleBigtableAdminV2TypeFloat64::class;
  protected $float64TypeDataType = '';
  protected $int64TypeType = GoogleBigtableAdminV2TypeInt64::class;
  protected $int64TypeDataType = '';
  protected $mapTypeType = GoogleBigtableAdminV2TypeMap::class;
  protected $mapTypeDataType = '';
  protected $protoTypeType = GoogleBigtableAdminV2TypeProto::class;
  protected $protoTypeDataType = '';
  protected $stringTypeType = GoogleBigtableAdminV2TypeString::class;
  protected $stringTypeDataType = '';
  protected $structTypeType = GoogleBigtableAdminV2TypeStruct::class;
  protected $structTypeDataType = '';
  protected $timestampTypeType = GoogleBigtableAdminV2TypeTimestamp::class;
  protected $timestampTypeDataType = '';

  
  public function setAggregateType(GoogleBigtableAdminV2TypeAggregate $aggregateType)
  {
    $this->aggregateType = $aggregateType;
  }
  
  public function getAggregateType()
  {
    return $this->aggregateType;
  }
  
  public function setArrayType(GoogleBigtableAdminV2TypeArray $arrayType)
  {
    $this->arrayType = $arrayType;
  }
  
  public function getArrayType()
  {
    return $this->arrayType;
  }
  
  public function setBoolType(GoogleBigtableAdminV2TypeBool $boolType)
  {
    $this->boolType = $boolType;
  }
  
  public function getBoolType()
  {
    return $this->boolType;
  }
  
  public function setBytesType(GoogleBigtableAdminV2TypeBytes $bytesType)
  {
    $this->bytesType = $bytesType;
  }
  
  public function getBytesType()
  {
    return $this->bytesType;
  }
  
  public function setDateType(GoogleBigtableAdminV2TypeDate $dateType)
  {
    $this->dateType = $dateType;
  }
  
  public function getDateType()
  {
    return $this->dateType;
  }
  
  public function setEnumType(GoogleBigtableAdminV2TypeEnum $enumType)
  {
    $this->enumType = $enumType;
  }
  
  public function getEnumType()
  {
    return $this->enumType;
  }
  
  public function setFloat32Type(GoogleBigtableAdminV2TypeFloat32 $float32Type)
  {
    $this->float32Type = $float32Type;
  }
  
  public function getFloat32Type()
  {
    return $this->float32Type;
  }
  
  public function setFloat64Type(GoogleBigtableAdminV2TypeFloat64 $float64Type)
  {
    $this->float64Type = $float64Type;
  }
  
  public function getFloat64Type()
  {
    return $this->float64Type;
  }
  
  public function setInt64Type(GoogleBigtableAdminV2TypeInt64 $int64Type)
  {
    $this->int64Type = $int64Type;
  }
  
  public function getInt64Type()
  {
    return $this->int64Type;
  }
  
  public function setMapType(GoogleBigtableAdminV2TypeMap $mapType)
  {
    $this->mapType = $mapType;
  }
  
  public function getMapType()
  {
    return $this->mapType;
  }
  
  public function setProtoType(GoogleBigtableAdminV2TypeProto $protoType)
  {
    $this->protoType = $protoType;
  }
  
  public function getProtoType()
  {
    return $this->protoType;
  }
  
  public function setStringType(GoogleBigtableAdminV2TypeString $stringType)
  {
    $this->stringType = $stringType;
  }
  
  public function getStringType()
  {
    return $this->stringType;
  }
  
  public function setStructType(GoogleBigtableAdminV2TypeStruct $structType)
  {
    $this->structType = $structType;
  }
  
  public function getStructType()
  {
    return $this->structType;
  }
  
  public function setTimestampType(GoogleBigtableAdminV2TypeTimestamp $timestampType)
  {
    $this->timestampType = $timestampType;
  }
  
  public function getTimestampType()
  {
    return $this->timestampType;
  }
}


class_alias(Type::class, 'Google_Service_BigtableAdmin_Type');
