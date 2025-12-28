<?php


namespace Google\Service\Compute;

class InterconnectGroupPhysicalStructure extends \Google\Collection
{
  protected $collection_key = 'metros';
  protected $metrosType = InterconnectGroupPhysicalStructureMetros::class;
  protected $metrosDataType = 'array';

  
  public function setMetros($metros)
  {
    $this->metros = $metros;
  }
  
  public function getMetros()
  {
    return $this->metros;
  }
}


class_alias(InterconnectGroupPhysicalStructure::class, 'Google_Service_Compute_InterconnectGroupPhysicalStructure');
