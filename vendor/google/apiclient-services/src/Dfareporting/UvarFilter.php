<?php


namespace Google\Service\Dfareporting;

class UvarFilter extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $complement;
  
  public $index;
  
  public $kind;
  
  public $match;
  
  public $values;

  
  public function setComplement($complement)
  {
    $this->complement = $complement;
  }
  
  public function getComplement()
  {
    return $this->complement;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMatch($match)
  {
    $this->match = $match;
  }
  
  public function getMatch()
  {
    return $this->match;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(UvarFilter::class, 'Google_Service_Dfareporting_UvarFilter');
