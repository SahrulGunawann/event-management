<?php


namespace Google\Service\CloudSearch;

class LinkData extends \Google\Model
{
  protected $attachmentType = SocialCommonAttachmentAttachment::class;
  protected $attachmentDataType = '';
  
  public $attachmentRenderHint;
  
  public $displayUrl;
  
  public $linkTarget;
  
  public $linkType;
  
  public $title;

  
  public function setAttachment(SocialCommonAttachmentAttachment $attachment)
  {
    $this->attachment = $attachment;
  }
  
  public function getAttachment()
  {
    return $this->attachment;
  }
  
  public function setAttachmentRenderHint($attachmentRenderHint)
  {
    $this->attachmentRenderHint = $attachmentRenderHint;
  }
  
  public function getAttachmentRenderHint()
  {
    return $this->attachmentRenderHint;
  }
  
  public function setDisplayUrl($displayUrl)
  {
    $this->displayUrl = $displayUrl;
  }
  
  public function getDisplayUrl()
  {
    return $this->displayUrl;
  }
  
  public function setLinkTarget($linkTarget)
  {
    $this->linkTarget = $linkTarget;
  }
  
  public function getLinkTarget()
  {
    return $this->linkTarget;
  }
  
  public function setLinkType($linkType)
  {
    $this->linkType = $linkType;
  }
  
  public function getLinkType()
  {
    return $this->linkType;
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


class_alias(LinkData::class, 'Google_Service_CloudSearch_LinkData');
