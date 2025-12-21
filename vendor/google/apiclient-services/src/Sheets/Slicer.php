<?php


namespace Google\Service\Sheets;

class Slicer extends \Google\Model
{
  protected $positionType = EmbeddedObjectPosition::class;
  protected $positionDataType = '';
  
  public $slicerId;
  protected $specType = SlicerSpec::class;
  protected $specDataType = '';

  
  public function setPosition(EmbeddedObjectPosition $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setSlicerId($slicerId)
  {
    $this->slicerId = $slicerId;
  }
  
  public function getSlicerId()
  {
    return $this->slicerId;
  }
  
  public function setSpec(SlicerSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(Slicer::class, 'Google_Service_Sheets_Slicer');
