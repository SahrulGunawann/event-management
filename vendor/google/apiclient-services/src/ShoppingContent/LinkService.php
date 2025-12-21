<?php


namespace Google\Service\ShoppingContent;

class LinkService extends \Google\Model
{
  
  public $service;
  
  public $status;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(LinkService::class, 'Google_Service_ShoppingContent_LinkService');
