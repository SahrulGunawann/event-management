<?php


namespace Google\Service\Dataform;

class LoadConfig extends \Google\Model
{
  protected $appendType = SimpleLoadMode::class;
  protected $appendDataType = '';
  protected $maximumType = IncrementalLoadMode::class;
  protected $maximumDataType = '';
  protected $replaceType = SimpleLoadMode::class;
  protected $replaceDataType = '';
  protected $uniqueType = IncrementalLoadMode::class;
  protected $uniqueDataType = '';

  
  public function setAppend(SimpleLoadMode $append)
  {
    $this->append = $append;
  }
  
  public function getAppend()
  {
    return $this->append;
  }
  
  public function setMaximum(IncrementalLoadMode $maximum)
  {
    $this->maximum = $maximum;
  }
  
  public function getMaximum()
  {
    return $this->maximum;
  }
  
  public function setReplace(SimpleLoadMode $replace)
  {
    $this->replace = $replace;
  }
  
  public function getReplace()
  {
    return $this->replace;
  }
  
  public function setUnique(IncrementalLoadMode $unique)
  {
    $this->unique = $unique;
  }
  
  public function getUnique()
  {
    return $this->unique;
  }
}


class_alias(LoadConfig::class, 'Google_Service_Dataform_LoadConfig');
