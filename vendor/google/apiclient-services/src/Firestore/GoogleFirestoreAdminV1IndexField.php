<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1IndexField extends \Google\Model
{
  
  public const ARRAY_CONFIG_ARRAY_CONFIG_UNSPECIFIED = 'ARRAY_CONFIG_UNSPECIFIED';
  
  public const ARRAY_CONFIG_CONTAINS = 'CONTAINS';
  
  public const ORDER_ORDER_UNSPECIFIED = 'ORDER_UNSPECIFIED';
  
  public const ORDER_ASCENDING = 'ASCENDING';
  
  public const ORDER_DESCENDING = 'DESCENDING';
  
  public $arrayConfig;
  
  public $fieldPath;
  
  public $order;
  protected $vectorConfigType = GoogleFirestoreAdminV1VectorConfig::class;
  protected $vectorConfigDataType = '';

  
  public function setArrayConfig($arrayConfig)
  {
    $this->arrayConfig = $arrayConfig;
  }
  
  public function getArrayConfig()
  {
    return $this->arrayConfig;
  }
  
  public function setFieldPath($fieldPath)
  {
    $this->fieldPath = $fieldPath;
  }
  
  public function getFieldPath()
  {
    return $this->fieldPath;
  }
  
  public function setOrder($order)
  {
    $this->order = $order;
  }
  
  public function getOrder()
  {
    return $this->order;
  }
  
  public function setVectorConfig(GoogleFirestoreAdminV1VectorConfig $vectorConfig)
  {
    $this->vectorConfig = $vectorConfig;
  }
  
  public function getVectorConfig()
  {
    return $this->vectorConfig;
  }
}


class_alias(GoogleFirestoreAdminV1IndexField::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1IndexField');
