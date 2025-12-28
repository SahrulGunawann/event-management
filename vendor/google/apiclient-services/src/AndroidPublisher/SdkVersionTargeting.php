<?php


namespace Google\Service\AndroidPublisher;

class SdkVersionTargeting extends \Google\Collection
{
  protected $collection_key = 'value';
  protected $alternativesType = SdkVersion::class;
  protected $alternativesDataType = 'array';
  protected $valueType = SdkVersion::class;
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


class_alias(SdkVersionTargeting::class, 'Google_Service_AndroidPublisher_SdkVersionTargeting');
