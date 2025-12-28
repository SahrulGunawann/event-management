<?php


namespace Google\Service\AndroidPublisher;

class TextureCompressionFormatTargeting extends \Google\Collection
{
  protected $collection_key = 'value';
  protected $alternativesType = TextureCompressionFormat::class;
  protected $alternativesDataType = 'array';
  protected $valueType = TextureCompressionFormat::class;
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


class_alias(TextureCompressionFormatTargeting::class, 'Google_Service_AndroidPublisher_TextureCompressionFormatTargeting');
