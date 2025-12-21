<?php


namespace Google\Service\Sheets;

class UpdateSlicerSpecRequest extends \Google\Model
{
  
  public $fields;
  
  public $slicerId;
  protected $specType = SlicerSpec::class;
  protected $specDataType = '';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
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


class_alias(UpdateSlicerSpecRequest::class, 'Google_Service_Sheets_UpdateSlicerSpecRequest');
