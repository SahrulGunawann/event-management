<?php


namespace Google\Service\AndroidPublisher;

class ScreenDensityTargeting extends \Google\Collection
{
  protected $collection_key = 'value';
  protected $alternativesType = ScreenDensity::class;
  protected $alternativesDataType = 'array';
  protected $valueType = ScreenDensity::class;
  protected $valueDataType = 'array';

  
  public function setAlternatives($alternatives)
  {
    $this->alternatives = $alternatives;
  }
  
  public function getAlternatives()
  {
    return $this->alternatives;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(ScreenDensityTargeting::class, 'Google_Service_AndroidPublisher_ScreenDensityTargeting');
