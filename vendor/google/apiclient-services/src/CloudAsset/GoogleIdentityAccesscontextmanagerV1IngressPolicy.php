<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1IngressPolicy extends \Google\Model
{
  protected $ingressFromType = GoogleIdentityAccesscontextmanagerV1IngressFrom::class;
  protected $ingressFromDataType = '';
  protected $ingressToType = GoogleIdentityAccesscontextmanagerV1IngressTo::class;
  protected $ingressToDataType = '';
  
  public $title;

  
  public function setIngressFrom(GoogleIdentityAccesscontextmanagerV1IngressFrom $ingressFrom)
  {
    $this->ingressFrom = $ingressFrom;
  }
  
  public function getIngressFrom()
  {
    return $this->ingressFrom;
  }
  
  public function setIngressTo(GoogleIdentityAccesscontextmanagerV1IngressTo $ingressTo)
  {
    $this->ingressTo = $ingressTo;
  }
  
  public function getIngressTo()
  {
    return $this->ingressTo;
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


class_alias(GoogleIdentityAccesscontextmanagerV1IngressPolicy::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1IngressPolicy');
