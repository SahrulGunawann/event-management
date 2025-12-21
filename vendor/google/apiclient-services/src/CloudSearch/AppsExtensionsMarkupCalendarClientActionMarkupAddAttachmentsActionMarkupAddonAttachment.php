<?php


namespace Google\Service\CloudSearch;

class AppsExtensionsMarkupCalendarClientActionMarkupAddAttachmentsActionMarkupAddonAttachment extends \Google\Model
{
  
  public $iconUrl;
  
  public $mimeType;
  
  public $resourceUrl;
  
  public $title;

  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setResourceUrl($resourceUrl)
  {
    $this->resourceUrl = $resourceUrl;
  }
  
  public function getResourceUrl()
  {
    return $this->resourceUrl;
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


class_alias(AppsExtensionsMarkupCalendarClientActionMarkupAddAttachmentsActionMarkupAddonAttachment::class, 'Google_Service_CloudSearch_AppsExtensionsMarkupCalendarClientActionMarkupAddAttachmentsActionMarkupAddonAttachment');
