<?php


namespace Google\Service\Transcoder;

class EditAtom extends \Google\Collection
{
  protected $collection_key = 'inputs';
  
  public $endTimeOffset;
  
  public $inputs;
  
  public $key;
  
  public $startTimeOffset;

  
  public function setEndTimeOffset($endTimeOffset)
  {
    $this->endTimeOffset = $endTimeOffset;
  }
  
  public function getEndTimeOffset()
  {
    return $this->endTimeOffset;
  }
  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setStartTimeOffset($startTimeOffset)
  {
    $this->startTimeOffset = $startTimeOffset;
  }
  
  public function getStartTimeOffset()
  {
    return $this->startTimeOffset;
  }
}


class_alias(EditAtom::class, 'Google_Service_Transcoder_EditAtom');
