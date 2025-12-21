<?php


namespace Google\Service\Blogger;

class Blog extends \Google\Model
{
  public const STATUS_LIVE = 'LIVE';
  public const STATUS_DELETED = 'DELETED';
  
  public $customMetaData;
  
  public $description;
  
  public $id;
  
  public $kind;
  protected $localeType = BlogLocale::class;
  protected $localeDataType = '';
  
  public $name;
  protected $pagesType = BlogPages::class;
  protected $pagesDataType = '';
  protected $postsType = BlogPosts::class;
  protected $postsDataType = '';
  
  public $published;
  
  public $selfLink;
  
  public $status;
  
  public $updated;
  
  public $url;

  
  public function setCustomMetaData($customMetaData)
  {
    $this->customMetaData = $customMetaData;
  }
  
  public function getCustomMetaData()
  {
    return $this->customMetaData;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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
  
  public function setLocale(BlogLocale $locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPages(BlogPages $pages)
  {
    $this->pages = $pages;
  }
  
  public function getPages()
  {
    return $this->pages;
  }
  
  public function setPosts(BlogPosts $posts)
  {
    $this->posts = $posts;
  }
  
  public function getPosts()
  {
    return $this->posts;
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


class_alias(Blog::class, 'Google_Service_Blogger_Blog');
