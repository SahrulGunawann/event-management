<?php


namespace Google\Service\Dataform;

class ActionLoadConfig extends \Google\Model
{
  protected $appendType = ActionSimpleLoadMode::class;
  protected $appendDataType = '';
  protected $maximumType = ActionIncrementalLoadMode::class;
  protected $maximumDataType = '';
  protected $replaceType = ActionSimpleLoadMode::class;
  protected $replaceDataType = '';
  protected $uniqueType = ActionIncrementalLoadMode::class;
  protected $uniqueDataType = '';

  
  public function setAppend(ActionSimpleLoadMode $append)
  {
    $this->append = $append;
  }
  
  public function getAppend()
  {
    return $this->append;
  }
  
  public function setMaximum(ActionIncrementalLoadMode $maximum)
  {
    $this->maximum = $maximum;
  }
  
  public function getMaximum()
  {
    return $this->maximum;
  }
  
  public function setReplace(ActionSimpleLoadMode $replace)
  {
    $this->replace = $replace;
  }
  
  public function getReplace()
  {
    return $this->replace;
  }
  
  public function setUnique(ActionIncrementalLoadMode $unique)
  {
    $this->unique = $unique;
  }
  
  public function getUnique()
  {
    return $this->unique;
  }
}


class_alias(ActionLoadConfig::class, 'Google_Service_Dataform_ActionLoadConfig');
