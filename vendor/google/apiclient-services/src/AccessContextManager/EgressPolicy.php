<?php


namespace Google\Service\AccessContextManager;

class EgressPolicy extends \Google\Model
{
  protected $egressFromType = EgressFrom::class;
  protected $egressFromDataType = '';
  protected $egressToType = EgressTo::class;
  protected $egressToDataType = '';
  
  public $title;

  
  public function setEgressFrom(EgressFrom $egressFrom)
  {
    $this->egressFrom = $egressFrom;
  }
  
  public function getEgressFrom()
  {
    return $this->egressFrom;
  }
  
  public function setEgressTo(EgressTo $egressTo)
  {
    $this->egressTo = $egressTo;
  }
  
  public function getEgressTo()
  {
    return $this->egressTo;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(EgressPolicy::class, 'Google_Service_AccessContextManager_EgressPolicy');
