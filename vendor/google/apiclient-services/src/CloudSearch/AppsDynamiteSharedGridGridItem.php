<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedGridGridItem extends \Google\Model
{
  
  public $id;
  protected $imageType = AppsDynamiteSharedImageComponent::class;
  protected $imageDataType = '';
  public $image;
  
  public $layout;
  
  public $subtitle;
  
  public $textAlignment;
  
  public $title;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImage(AppsDynamiteSharedImageComponent $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setLayout($layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
  
  public function setSubtitle($subtitle)
  {
    $this->subtitle = $subtitle;
  }
  
  public function getSubtitle()
  {
    return $this->subtitle;
  }
  
  public function setTextAlignment($textAlignment)
  {
    $this->textAlignment = $textAlignment;
  }
  
  public function getTextAlignment()
  {
    return $this->textAlignment;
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


class_alias(AppsDynamiteSharedGridGridItem::class, 'Google_Service_CloudSearch_AppsDynamiteSharedGridGridItem');
