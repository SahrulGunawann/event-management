<?php


namespace Google\Service\CloudSearch;

class AppsExtensionsMarkupCalendarClientActionMarkupAddAttachmentsActionMarkup extends \Google\Collection
{
  protected $collection_key = 'addonAttachments';
  protected $addonAttachmentsType = AppsExtensionsMarkupCalendarClientActionMarkupAddAttachmentsActionMarkupAddonAttachment::class;
  protected $addonAttachmentsDataType = 'array';

  
  public function setAddonAttachments($addonAttachments)
  {
    $this->addonAttachments = $addonAttachments;
  }
  
  public function getAddonAttachments()
  {
    return $this->addonAttachments;
  }
}


class_alias(AppsExtensionsMarkupCalendarClientActionMarkupAddAttachmentsActionMarkup::class, 'Google_Service_CloudSearch_AppsExtensionsMarkupCalendarClientActionMarkupAddAttachmentsActionMarkup');
