<?php


namespace Google\Service\Docs;

class Link extends \Google\Model
{
  protected $bookmarkType = BookmarkLink::class;
  protected $bookmarkDataType = '';
  
  public $bookmarkId;
  protected $headingType = HeadingLink::class;
  protected $headingDataType = '';
  
  public $headingId;
  
  public $tabId;
  
  public $url;

  
  public function setBookmark(BookmarkLink $bookmark)
  {
    $this->bookmark = $bookmark;
  }
  
  public function getBookmark()
  {
    return $this->bookmark;
  }
  
  public function setBookmarkId($bookmarkId)
  {
    $this->bookmarkId = $bookmarkId;
  }
  
  public function getBookmarkId()
  {
    return $this->bookmarkId;
  }
  
  public function setHeading(HeadingLink $heading)
  {
    $this->heading = $heading;
  }
  
  public function getHeading()
  {
    return $this->heading;
  }
  
  public function setHeadingId($headingId)
  {
    $this->headingId = $headingId;
  }
  
  public function getHeadingId()
  {
    return $this->headingId;
  }
  
  public function setTabId($tabId)
  {
    $this->tabId = $tabId;
  }
  
  public function getTabId()
  {
    return $this->tabId;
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


class_alias(Link::class, 'Google_Service_Docs_Link');
