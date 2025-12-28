<?php


namespace Google\Service\Blogger;

class Post extends \Google\Collection
{
  public const READER_COMMENTS_ALLOW = 'ALLOW';
  public const READER_COMMENTS_DONT_ALLOW_SHOW_EXISTING = 'DONT_ALLOW_SHOW_EXISTING';
  public const READER_COMMENTS_DONT_ALLOW_HIDE_EXISTING = 'DONT_ALLOW_HIDE_EXISTING';
  public const STATUS_LIVE = 'LIVE';
  public const STATUS_DRAFT = 'DRAFT';
  public const STATUS_SCHEDULED = 'SCHEDULED';
  public const STATUS_SOFT_TRASHED = 'SOFT_TRASHED';
  protected $collection_key = 'labels';
  protected $authorType = PostAuthor::class;
  protected $authorDataType = '';
  protected $blogType = PostBlog::class;
  protected $blogDataType = '';
  
  public $content;
  
  public $customMetaData;
  
  public $etag;
  
  public $id;
  protected $imagesType = PostImages::class;
  protected $imagesDataType = 'array';
  
  public $kind;
  
  public $labels;
  protected $locationType = PostLocation::class;
  protected $locationDataType = '';
  
  public $published;
  
  public $readerComments;
  protected $repliesType = PostReplies::class;
  protected $repliesDataType = '';
  
  public $selfLink;
  
  public $status;
  
  public $title;
  
  public $titleLink;
  
  public $trashed;
  
  public $updated;
  
  public $url;

  
  public function setAuthor(PostAuthor $author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setBlog(PostBlog $blog)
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
  
  public function setCustomMetaData($customMetaData)
  {
    $this->customMetaData = $customMetaData;
  }
  
  public function getCustomMetaData()
  {
    return $this->customMetaData;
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
  
  public function setImages($images)
  {
    $this->images = $images;
  }
  
  public function getImages()
  {
    return $this->images;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocation(PostLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setPublished($published)
  {
    $this->published = $published;
  }
  
  public function getPublished()
  {
    return $this->published;
  }
  
  public function setReaderComments($readerComments)
  {
    $this->readerComments = $readerComments;
  }
  
  public function getReaderComments()
  {
    return $this->readerComments;
  }
  
  public function setReplies(PostReplies $replies)
  {
    $this->replies = $replies;
  }
  
  public function getReplies()
  {
    return $this->replies;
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
  
  public function setTitleLink($titleLink)
  {
    $this->titleLink = $titleLink;
  }
  
  public function getTitleLink()
  {
    return $this->titleLink;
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


class_alias(Post::class, 'Google_Service_Blogger_Post');
