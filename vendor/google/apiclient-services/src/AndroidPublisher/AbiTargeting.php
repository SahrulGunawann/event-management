<?php


namespace Google\Service\AndroidPublisher;

class AbiTargeting extends \Google\Collection
{
  protected $collection_key = 'value';
  protected $alternativesType = Abi::class;
  protected $alternativesDataType = 'array';
  protected $valueType = Abi::class;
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


class_alias(AbiTargeting::class, 'Google_Service_AndroidPublisher_AbiTargeting');
