<?php


namespace Google\Service\AccessContextManager;

class IngressPolicy extends \Google\Model
{
  protected $ingressFromType = IngressFrom::class;
  protected $ingressFromDataType = '';
  protected $ingressToType = IngressTo::class;
  protected $ingressToDataType = '';
  
  public $title;

  
  public function setIngressFrom(IngressFrom $ingressFrom)
  {
    $this->ingressFrom = $ingressFrom;
  }
  
  public function getIngressFrom()
  {
    return $this->ingressFrom;
  }
  
  public function setIngressTo(IngressTo $ingressTo)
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


class_alias(IngressPolicy::class, 'Google_Service_AccessContextManager_IngressPolicy');
