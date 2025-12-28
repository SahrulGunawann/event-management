<?php


namespace Google\Service\Logging;

class CreateLinkRequest extends \Google\Model
{
  protected $linkType = Link::class;
  protected $linkDataType = '';
  
  public $linkId;
  
  public $parent;

  
  public function setLink(Link $link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setLinkId($linkId)
  {
    $this->linkId = $linkId;
  }
  
  public function getLinkId()
  {
    return $this->linkId;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(CreateLinkRequest::class, 'Google_Service_Logging_CreateLinkRequest');
