<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Tensor extends \Google\Collection
{
  
  public const DTYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DTYPE_BOOL = 'BOOL';
  public const DTYPE_STRING = 'STRING';
  public const DTYPE_FLOAT = 'FLOAT';
  public const DTYPE_DOUBLE = 'DOUBLE';
  public const DTYPE_INT8 = 'INT8';
  public const DTYPE_INT16 = 'INT16';
  public const DTYPE_INT32 = 'INT32';
  public const DTYPE_INT64 = 'INT64';
  public const DTYPE_UINT8 = 'UINT8';
  public const DTYPE_UINT16 = 'UINT16';
  public const DTYPE_UINT32 = 'UINT32';
  public const DTYPE_UINT64 = 'UINT64';
  protected $collection_key = 'uintVal';
  
  public $boolVal;
  
  public $bytesVal;
  
  public $doubleVal;
  
  public $dtype;
  
  public $floatVal;
  
  public $int64Val;
  
  public $intVal;
  protected $listValType = GoogleCloudAiplatformV1Tensor::class;
  protected $listValDataType = 'array';
  
  public $shape;
  
  public $stringVal;
  protected $structValType = GoogleCloudAiplatformV1Tensor::class;
  protected $structValDataType = 'map';
  
  public $tensorVal;
  
  public $uint64Val;
  
  public $uintVal;

  
  public function setBoolVal($boolVal)
  {
    $this->boolVal = $boolVal;
  }
  
  public function getBoolVal()
  {
    return $this->boolVal;
  }
  
  public function setBytesVal($bytesVal)
  {
    $this->bytesVal = $bytesVal;
  }
  
  public function getBytesVal()
  {
    return $this->bytesVal;
  }
  public function setDoubleVal($doubleVal)
  {
    $this->doubleVal = $doubleVal;
  }
  public function getDoubleVal()
  {
    return $this->doubleVal;
  }
  
  public function setDtype($dtype)
  {
    $this->dtype = $dtype;
  }
  
  public function getDtype()
  {
    return $this->dtype;
  }
  
  public function setFloatVal($floatVal)
  {
    $this->floatVal = $floatVal;
  }
  
  public function getFloatVal()
  {
    return $this->floatVal;
  }
  
  public function setInt64Val($int64Val)
  {
    $this->int64Val = $int64Val;
  }
  
  public function getInt64Val()
  {
    return $this->int64Val;
  }
  
  public function setIntVal($intVal)
  {
    $this->intVal = $intVal;
  }
  
  public function getIntVal()
  {
    return $this->intVal;
  }
  
  public function setListVal($listVal)
  {
    $this->listVal = $listVal;
  }
  
  public function getListVal()
  {
    return $this->listVal;
  }
  
  public function setShape($shape)
  {
    $this->shape = $shape;
  }
  
  public function getShape()
  {
    return $this->shape;
  }
  
  public function setStringVal($stringVal)
  {
    $this->stringVal = $stringVal;
  }
  
  public function getStringVal()
  {
    return $this->stringVal;
  }
  
  public function setStructVal($structVal)
  {
    $this->structVal = $structVal;
  }
  
  public function getStructVal()
  {
    return $this->structVal;
  }
  
  public function setTensorVal($tensorVal)
  {
    $this->tensorVal = $tensorVal;
  }
  
  public function getTensorVal()
  {
    return $this->tensorVal;
  }
  
  public function setUint64Val($uint64Val)
  {
    $this->uint64Val = $uint64Val;
  }
  
  public function getUint64Val()
  {
    return $this->uint64Val;
  }
  
  public function setUintVal($uintVal)
  {
    $this->uintVal = $uintVal;
  }
  
  public function getUintVal()
  {
    return $this->uintVal;
  }
}


class_alias(GoogleCloudAiplatformV1Tensor::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Tensor');
