<?php


namespace Google\Service\Directory;

class SchemaFieldSpecNumericIndexingSpec extends \Google\Model
{
  
  public $maxValue;
  
  public $minValue;

  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  public function getMinValue()
  {
    return $this->minValue;
  }
}


class_alias(SchemaFieldSpecNumericIndexingSpec::class, 'Google_Service_Directory_SchemaFieldSpecNumericIndexingSpec');
