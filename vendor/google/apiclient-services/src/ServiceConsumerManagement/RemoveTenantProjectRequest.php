<?php


namespace Google\Service\ServiceConsumerManagement;

class RemoveTenantProjectRequest extends \Google\Model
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


class_alias(RemoveTenantProjectRequest::class, 'Google_Service_ServiceConsumerManagement_RemoveTenantProjectRequest');
