<?php


namespace Google\Service\Bigquery;

class FeatureValue extends \Google\Model
{
  protected $categoricalValueType = CategoricalValue::class;
  protected $categoricalValueDataType = '';
  
  public $featureColumn;
  
  public $numericalValue;

  
  public function setCategoricalValue(CategoricalValue $categoricalValue)
  {
    $this->categoricalValue = $categoricalValue;
  }
  
  public function getCategoricalValue()
  {
    return $this->categoricalValue;
  }
  
  public function setFeatureColumn($featureColumn)
  {
    $this->featureColumn = $featureColumn;
  }
  
  public function getFeatureColumn()
  {
    return $this->featureColumn;
  }
  public function setNumericalValue($numericalValue)
  {
    $this->numericalValue = $numericalValue;
  }
  public function getNumericalValue()
  {
    return $this->numericalValue;
  }
}


class_alias(FeatureValue::class, 'Google_Service_Bigquery_FeatureValue');
