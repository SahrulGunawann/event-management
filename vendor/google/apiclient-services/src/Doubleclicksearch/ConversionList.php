<?php


namespace Google\Service\Doubleclicksearch;

class ConversionList extends \Google\Collection
{
  protected $collection_key = 'conversion';
  protected $conversionType = Conversion::class;
  protected $conversionDataType = 'array';
  
  public $kind;

  
  public function setConversion($conversion)
  {
    $this->conversion = $conversion;
  }
  
  public function getConversion()
  {
    return $this->conversion;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ConversionList::class, 'Google_Service_Doubleclicksearch_ConversionList');
