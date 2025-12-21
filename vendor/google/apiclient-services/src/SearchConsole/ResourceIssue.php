<?php


namespace Google\Service\SearchConsole;

class ResourceIssue extends \Google\Model
{
  protected $blockedResourceType = BlockedResource::class;
  protected $blockedResourceDataType = '';

  
  public function setBlockedResource(BlockedResource $blockedResource)
  {
    $this->blockedResource = $blockedResource;
  }
  
  public function getBlockedResource()
  {
    return $this->blockedResource;
  }
}


class_alias(ResourceIssue::class, 'Google_Service_SearchConsole_ResourceIssue');
