<?php


namespace Google\Service\AndroidPublisher;

class MultiAbiTargeting extends \Google\Collection
{
  protected $collection_key = 'value';
  protected $alternativesType = MultiAbi::class;
  protected $alternativesDataType = 'array';
  protected $valueType = MultiAbi::class;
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


class_alias(MultiAbiTargeting::class, 'Google_Service_AndroidPublisher_MultiAbiTargeting');
