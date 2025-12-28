<?php


namespace Google\Service\Compute;

class InterconnectAttachmentParams extends \Google\Model
{
  
  public $resourceManagerTags;

  
  public function setResourceManagerTags($resourceManagerTags)
  {
    $this->resourceManagerTags = $resourceManagerTags;
  }
  
  public function getResourceManagerTags()
  {
    return $this->resourceManagerTags;
  }
}


class_alias(InterconnectAttachmentParams::class, 'Google_Service_Compute_InterconnectAttachmentParams');
