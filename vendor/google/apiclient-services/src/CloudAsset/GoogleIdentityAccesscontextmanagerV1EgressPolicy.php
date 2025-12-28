<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1EgressPolicy extends \Google\Model
{
  protected $egressFromType = GoogleIdentityAccesscontextmanagerV1EgressFrom::class;
  protected $egressFromDataType = '';
  protected $egressToType = GoogleIdentityAccesscontextmanagerV1EgressTo::class;
  protected $egressToDataType = '';
  
  public $title;

  
  public function setEgressFrom(GoogleIdentityAccesscontextmanagerV1EgressFrom $egressFrom)
  {
    $this->egressFrom = $egressFrom;
  }
  
  public function getEgressFrom()
  {
    return $this->egressFrom;
  }
  
  public function setEgressTo(GoogleIdentityAccesscontextmanagerV1EgressTo $egressTo)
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


class_alias(GoogleIdentityAccesscontextmanagerV1EgressPolicy::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1EgressPolicy');
