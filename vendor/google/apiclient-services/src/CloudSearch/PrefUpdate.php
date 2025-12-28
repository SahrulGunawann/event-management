<?php


namespace Google\Service\CloudSearch;

class PrefUpdate extends \Google\Model
{
  
  public $name;
  protected $preStateType = FuseboxPrefUpdatePreState::class;
  protected $preStateDataType = '';
  protected $prefDeletedType = PrefDeleted::class;
  protected $prefDeletedDataType = '';
  protected $prefWrittenType = PrefWritten::class;
  protected $prefWrittenDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreState(FuseboxPrefUpdatePreState $preState)
  {
    $this->preState = $preState;
  }
  
  public function getPreState()
  {
    return $this->preState;
  }
  
  public function setPrefDeleted(PrefDeleted $prefDeleted)
  {
    $this->prefDeleted = $prefDeleted;
  }
  
  public function getPrefDeleted()
  {
    return $this->prefDeleted;
  }
  
  public function setPrefWritten(PrefWritten $prefWritten)
  {
    $this->prefWritten = $prefWritten;
  }
  
  public function getPrefWritten()
  {
    return $this->prefWritten;
  }
}


class_alias(PrefUpdate::class, 'Google_Service_CloudSearch_PrefUpdate');
