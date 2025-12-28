<?php


namespace Google\Service\CloudSearch;

class GridItem extends \Google\Model
{
  
  public $identifier;
  protected $imageType = ImageComponent::class;
  protected $imageDataType = '';
  
  public $layout;
  
  public $subtitle;
  
  public $textAlignment;
  
  public $title;

  
  public function setIdentifier($identifier)
  {
    $this->identifier = $identifier;
  }
  
  public function getIdentifier()
  {
    return $this->identifier;
  }
  
  public function setImage(ImageComponent $image)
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


class_alias(GridItem::class, 'Google_Service_CloudSearch_GridItem');
