<?php


namespace Google\Service\ServiceConsumerManagement;

class UndeleteTenantProjectRequest extends \Google\Model
{
  
  public $tag;

  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(UndeleteTenantProjectRequest::class, 'Google_Service_ServiceConsumerManagement_UndeleteTenantProjectRequest');
