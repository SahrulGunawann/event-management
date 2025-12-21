<?php


namespace Google\Service\ServiceConsumerManagement;

class DeleteTenantProjectRequest extends \Google\Model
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


class_alias(DeleteTenantProjectRequest::class, 'Google_Service_ServiceConsumerManagement_DeleteTenantProjectRequest');
