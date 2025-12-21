<?php


namespace Google\Service\Blogger;

class PostAuthor extends \Google\Model
{
  
  public $displayName;
  
  public $id;
  protected $imageType = PostAuthorImage::class;
  protected $imageDataType = '';
  
  public $url;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImage(PostAuthorImage $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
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


class_alias(PostAuthor::class, 'Google_Service_Blogger_PostAuthor');
