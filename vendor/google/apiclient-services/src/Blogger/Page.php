<?php


namespace Google\Service\Blogger;

class Page extends \Google\Model
{
  public const STATUS_LIVE = 'LIVE';
  public const STATUS_DRAFT = 'DRAFT';
  public const STATUS_SOFT_TRASHED = 'SOFT_TRASHED';
  protected $authorType = PageAuthor::class;
  protected $authorDataType = '';
  protected $blogType = PageBlog::class;
  protected $blogDataType = '';
  
  public $content;
  
  public $etag;
  
  public $id;
  
  public $kind;
  
  public $published;
  
  public $selfLink;
  
  public $status;
  
  public $title;
  
  public $trashed;
  
  public $updated;
  
  public $url;

  
  public function setAuthor(PageAuthor $author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setBlog(PageBlog $blog)
  {
    $this->blog = $blog;
  }
  
  public function getBlog()
  {
    return $this->blog;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPublished($published)
  {
    $this->published = $published;
  }
  
  public function getPublished()
  {
    return $this->published;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTrashed($trashed)
  {
    $this->trashed = $trashed;
  }
  
  public function getTrashed()
  {
    return $this->trashed;
  }
  
  public function setUpdated($updated)
  {
    $this->updated = $updated;
  }
  
  public function getUpdated()
  {
    return $this->updated;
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


class_alias(Page::class, 'Google_Service_Blogger_Page');
