<?php


namespace Google\Service\Slides;

class Link extends \Google\Model
{
  
  public const RELATIVE_LINK_RELATIVE_SLIDE_LINK_UNSPECIFIED = 'RELATIVE_SLIDE_LINK_UNSPECIFIED';
  
  public const RELATIVE_LINK_NEXT_SLIDE = 'NEXT_SLIDE';
  
  public const RELATIVE_LINK_PREVIOUS_SLIDE = 'PREVIOUS_SLIDE';
  
  public const RELATIVE_LINK_FIRST_SLIDE = 'FIRST_SLIDE';
  
  public const RELATIVE_LINK_LAST_SLIDE = 'LAST_SLIDE';
  
  public $pageObjectId;
  
  public $relativeLink;
  
  public $slideIndex;
  
  public $url;

  
  public function setPageObjectId($pageObjectId)
  {
    $this->pageObjectId = $pageObjectId;
  }
  
  public function getPageObjectId()
  {
    return $this->pageObjectId;
  }
  
  public function setRelativeLink($relativeLink)
  {
    $this->relativeLink = $relativeLink;
  }
  
  public function getRelativeLink()
  {
    return $this->relativeLink;
  }
  
  public function setSlideIndex($slideIndex)
  {
    $this->slideIndex = $slideIndex;
  }
  
  public function getSlideIndex()
  {
    return $this->slideIndex;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(Link::class, 'Google_Service_Slides_Link');
