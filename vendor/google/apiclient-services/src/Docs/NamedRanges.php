<?php


namespace Google\Service\Docs;

class NamedRanges extends \Google\Collection
{
  protected $collection_key = 'namedRanges';
  
  public $name;
  protected $namedRangesType = NamedRange::class;
  protected $namedRangesDataType = 'array';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNamedRanges($namedRanges)
  {
    $this->namedRanges = $namedRanges;
  }
  
  public function getNamedRanges()
  {
    return $this->namedRanges;
  }
}


class_alias(NamedRanges::class, 'Google_Service_Docs_NamedRanges');
