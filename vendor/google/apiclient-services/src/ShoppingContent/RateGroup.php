<?php


namespace Google\Service\ShoppingContent;

class RateGroup extends \Google\Collection
{
  protected $collection_key = 'subtables';
  
  public $applicableShippingLabels;
  protected $carrierRatesType = CarrierRate::class;
  protected $carrierRatesDataType = 'array';
  protected $mainTableType = Table::class;
  protected $mainTableDataType = '';
  
  public $name;
  protected $singleValueType = Value::class;
  protected $singleValueDataType = '';
  protected $subtablesType = Table::class;
  protected $subtablesDataType = 'array';

  
  public function setApplicableShippingLabels($applicableShippingLabels)
  {
    $this->applicableShippingLabels = $applicableShippingLabels;
  }
  
  public function getApplicableShippingLabels()
  {
    return $this->applicableShippingLabels;
  }
  
  public function setCarrierRates($carrierRates)
  {
    $this->carrierRates = $carrierRates;
  }
  
  public function getCarrierRates()
  {
    return $this->carrierRates;
  }
  
  public function setMainTable(Table $mainTable)
  {
    $this->mainTable = $mainTable;
  }
  
  public function getMainTable()
  {
    return $this->mainTable;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSingleValue(Value $singleValue)
  {
    $this->singleValue = $singleValue;
  }
  
  public function getSingleValue()
  {
    return $this->singleValue;
  }
  
  public function setSubtables($subtables)
  {
    $this->subtables = $subtables;
  }
  
  public function getSubtables()
  {
    return $this->subtables;
  }
}


class_alias(RateGroup::class, 'Google_Service_ShoppingContent_RateGroup');
