<?php


namespace Google\Service\ShoppingContent;

class RegionPostalCodeAreaPostalCodeRange extends \Google\Model
{
  
  public $begin;
  
  public $end;

  
  public function setBegin($begin)
  {
    $this->begin = $begin;
  }
  
  public function getBegin()
  {
    return $this->begin;
  }
  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
}


class_alias(RegionPostalCodeAreaPostalCodeRange::class, 'Google_Service_ShoppingContent_RegionPostalCodeAreaPostalCodeRange');
